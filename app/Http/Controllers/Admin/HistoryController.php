<?php

namespace App\Http\Controllers\Admin;

use App\Models\ActivityLog;
use App\Support\History\Restorer;
use Illuminate\Http\Request;

/**
 * Admin > History: who changed what and when, with the stored versions. Administrators see everything and can
 * restore; Editors can look at the areas they work in. Entries cannot be edited or deleted.
 */
class HistoryController extends AdminController
{
    /** History areas an Editor may read (matching the screens they can use). */
    private const EDITOR_TYPES = ['Package', 'Tour type', 'Destination', 'Travel style', 'Page', 'Travel guide', 'Media'];

    public function index(Request $request)
    {
        $f = $request->validate([
            'user' => ['nullable', 'string', 'max:190'], 'action' => ['nullable', 'string', 'max:30'], 'area' => ['nullable', 'string', 'max:60'],
            'from' => ['nullable', 'date'], 'to' => ['nullable', 'date'], 'q' => ['nullable', 'string', 'max:100'],
        ]);

        $logs = $this->visible($request)
            ->select(['id', 'admin_user_id', 'user_name', 'user_email', 'action', 'subject_type', 'subject_class', 'subject_label', 'summary', 'changes', 'ip', 'created_at'])
            ->selectRaw('(`before` IS NOT NULL OR `after` IS NOT NULL) as has_version')
            ->when($f['user'] ?? null, fn ($q, $v) => $q->where('user_email', $v))
            ->when($f['action'] ?? null, fn ($q, $v) => $q->where('action', $v))
            ->when($f['area'] ?? null, fn ($q, $v) => $q->where('subject_type', $v))
            ->when($f['from'] ?? null, fn ($q, $v) => $q->where('created_at', '>=', $v.' 00:00:00'))
            ->when($f['to'] ?? null, fn ($q, $v) => $q->where('created_at', '<=', $v.' 23:59:59'))
            ->when($f['q'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w->where('summary', 'like', "%{$v}%")->orWhere('subject_label', 'like', "%{$v}%")->orWhere('changes', 'like', "%{$v}%")))
            ->latest('created_at')->latest('id')
            ->paginate(10)->withQueryString();

        return view('admin.history', [
            'logs' => $logs,
            'roles' => \App\Models\AdminUser::whereIn('id', $logs->pluck('admin_user_id')->filter())->pluck('role', 'id'),
            'users' => $this->visible($request)->whereNotNull('user_email')->distinct()->orderBy('user_email')->pluck('user_name', 'user_email'),
            'areas' => $this->visible($request)->whereNotNull('subject_type')->distinct()->orderBy('subject_type')->pluck('subject_type'),
        ]);
    }

    public function show(Request $request, int $log)
    {
        $log = $this->visible($request)->findOrFail($log);
        $sides = array_keys(array_filter(['before' => $log->before !== null, 'after' => $log->after !== null]));
        $side = in_array($request->query('side'), $sides, true) ? $request->query('side') : ($sides[0] ?? 'before');

        return view('admin.history-show', ['log' => $log, 'sides' => $sides, 'side' => $side, 'preview' => Restorer::preview($log, $side)]);
    }

    /** Administrators only (the route is outside the Editor areas, so Editors get 403). */
    public function restore(Request $request, int $log)
    {
        $log = ActivityLog::findOrFail($log);
        $data = $request->validate([
            'side' => ['required', 'in:before,after'],
            'fields' => ['nullable', 'array'], 'fields.*' => ['string', 'max:60'],
            'new_slug' => ['nullable', 'string', 'max:150'],
            'confirm' => ['accepted'],
        ], ['confirm.accepted' => 'Tick the confirmation box to restore.']);

        $warnings = Restorer::restore($log, $data['side'], $data['fields'] ?? [], $data['new_slug'] ?? null);

        return redirect()->route('admin.history.index')->with('status', 'Version restored. The restore is in the History too, so it can be undone.')->with('warnings', $warnings);
    }

    private function visible(Request $request)
    {
        return ActivityLog::query()->when($request->user('admin')->isEditor(), fn ($q) => $q->whereIn('subject_type', self::EDITOR_TYPES));
    }
}
