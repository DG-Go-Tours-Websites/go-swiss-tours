@extends('admin.layout')
@section('title', 'Trash')
@section('heading', 'Trash')

@section('content')
@php $days = \App\Http\Controllers\Admin\TrashController::DAYS; @endphp
<p class="mb-4 max-w-3xl text-ink-soft">Deleted content stays here for {{ $days }} days, then it is removed for good. Restore puts it back; Delete permanently cannot be undone.</p>

<div class="overflow-x-auto rounded-xl bg-white shadow"><table class="w-full text-sm">
    <thead class="bg-brand-cream text-left"><tr><th class="p-3">Item</th><th class="p-3">Deleted</th><th class="p-3">Restore</th><th class="p-3">Delete permanently</th></tr></thead>
    <tbody>@forelse($items as $item)
        @php $key = $item['type'].'-'.$item['id']; @endphp
        <tr class="border-t align-top">
            <td class="p-3"><span class="font-bold">{{ $item['label'] }}</span><br><span class="text-xs text-ink-soft">{{ $item['area'] }}</span></td>
            <td class="p-3 whitespace-nowrap">{{ $item['deleted']->format('d M Y') }}<br><span class="text-xs text-ink-soft">removed {{ $item['deleted']->copy()->addDays($days)->format('d M Y') }}</span></td>
            <td class="p-3">
                <form method="post" action="{{ route('admin.trash.restore', [$item['type'], $item['id']]) }}" class="space-y-2">@csrf
                    @if(request('slug_for') === $key)
                        <label class="block text-xs font-bold">New slug <input type="text" name="new_slug" required class="field-input mt-1 !min-h-9 !py-1"></label>
                    @endif
                    <button class="btn btn-outline btn-sm">Restore</button>
                </form>
            </td>
            <td class="p-3">
                <details>
                    <summary class="cursor-pointer font-bold text-brand-red underline">Delete permanently</summary>
                    <form method="post" action="{{ route('admin.trash.destroy', [$item['type'], $item['id']]) }}" class="mt-2 space-y-2" data-reauth data-options="{{ route('admin.trash.passkey-options') }}">
                        @csrf @method('DELETE')
                        <label class="block text-xs font-bold">Your password <input type="password" name="password" autocomplete="current-password" class="field-input mt-1 !min-h-9 !py-1"></label>
                        <input type="hidden" name="passkey">
                        <div class="flex flex-wrap gap-2">
                            <button class="btn btn-primary btn-sm">Delete for good</button>
                            @if($hasPasskey)<button type="button" class="btn btn-outline btn-sm" data-reauth-passkey>Use a passkey</button>@endif
                        </div>
                    </form>
                </details>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="p-6 text-ink-soft">The Trash is empty.</td></tr>
    @endforelse</tbody>
</table></div>
@endsection
