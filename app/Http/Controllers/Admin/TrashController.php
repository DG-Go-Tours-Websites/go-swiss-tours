<?php

namespace App\Http\Controllers\Admin;

use App\Models\ActivityLog;
use App\Models\Faq;
use App\Services\Security\Passkeys;
use App\Support\History\Restorer;
use App\Support\History\Versions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Admin > Trash (Administrators only): deleted content for 60 days, with Restore and Delete permanently. */
class TrashController extends AdminController
{
    public const DAYS = 60;

    private const SESSION = 'admin_trash_passkey';

    public function index(Request $request)
    {
        $items = collect(Versions::TRASHABLE)->flatMap(fn ($class) => $this->trashed($class)->get()->map(fn (Model $m) => [
            'type' => Str::kebab(class_basename($class)), 'id' => $m->getKey(), 'area' => ActivityLog::TYPES[$class],
            'label' => Str::limit((string) ($m->title ?? $m->name ?? $m->question ?? $m->original_name ?? $m->key ?? '#'.$m->getKey()), 90),
            'deleted' => $m->deleted_at,
        ]))->sortByDesc('deleted')->values();

        return view('admin.trash', ['items' => $items, 'hasPasskey' => $request->user('admin')->passkeys()->exists()]);
    }

    public function restore(Request $request, string $type, int $id)
    {
        $data = $request->validate(['new_slug' => ['nullable', 'string', 'max:150']]);
        $record = $this->record($type, $id);

        try {
            $warnings = Restorer::untrash($record, $data['new_slug'] ?? null);
        } catch (ValidationException $e) {
            // ask for the new slug on the row it belongs to
            throw $e->redirectTo(route('admin.trash.index', ['slug_for' => $type.'-'.$id]));
        }

        return redirect()->route('admin.trash.index')->with('status', 'Restored.')->with('warnings', $warnings);
    }

    public function destroy(Request $request, Passkeys $passkeys, string $type, int $id)
    {
        $this->confirmIdentity($request, $passkeys);
        $record = $this->record($type, $id);

        if ($why = Restorer::purge($record)) {
            return back()->withErrors(['delete' => $why]);
        }

        return redirect()->route('admin.trash.index')->with('status', 'Permanently deleted.');
    }

    public function passkeyOptions(Request $request, Passkeys $passkeys)
    {
        $o = $passkeys->requestOptions($request->getHost());
        $request->session()->put(self::SESSION, $o['json']);

        return response()->json($o['options']);
    }

    /** Permanent delete asks for the password or a passkey again. */
    private function confirmIdentity(Request $request, Passkeys $passkeys): void
    {
        $request->validate(['password' => ['nullable', 'string', 'max:200'], 'passkey' => ['nullable', 'string', 'max:10000']]);
        $user = $request->user('admin');

        if ($request->filled('passkey')) {
            $options = $request->session()->pull(self::SESSION);
            if ($options && $passkeys->verifyLogin($request->input('passkey'), $options, $request->getHost())?->is($user)) {
                return;
            }
        } elseif ($request->filled('password') && Hash::check($request->input('password'), $user->password)) {
            return;
        }

        throw ValidationException::withMessages(['password' => 'Enter your password (or use your passkey) to delete permanently.']);
    }

    private function trashed(string $class)
    {
        // package FAQs are part of their package, never trash items of their own
        return $class::onlyTrashed()->when($class === Faq::class, fn ($q) => $q->whereNull('package_id'));
    }

    private function record(string $type, int $id): Model
    {
        $class = collect(Versions::TRASHABLE)->first(fn ($c) => Str::kebab(class_basename($c)) === $type);
        abort_unless($class, 404);

        return $this->trashed($class)->findOrFail($id);
    }
}
