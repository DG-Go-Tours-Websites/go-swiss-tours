@extends('admin.layout')
@section('title', 'History')
@section('heading', 'History')

@section('content')
@php
    $isEditor = auth('admin')->user()->isEditor();
    $label = 'block text-sm font-bold';
    $th = 'px-3 py-3 text-left text-xs font-bold uppercase tracking-wider text-ink-soft';
    // action badge colours (site palette): red = removed or failed, blue = brought back or signed in, navy = edited
    $badge = fn (string $action) => match (true) {
        in_array($action, ['deleted', 'trashed', 'login_failed', 'ip_blocked'], true) => 'bg-brand-red/15 text-brand-red-dark',
        in_array($action, ['restored', 'login', 'ip_unblocked'], true) => 'bg-brand-sky text-brand-navy',
        $action === 'created' => 'bg-brand-gold/30 text-brand-navy',
        default => 'bg-brand-sand text-brand-navy',
    };
    // one stored value as readable text
    $show = function (string $field, $value) {
        if (preg_match('/^(is_|noindex$)|_enabled$/', $field)) {
            return $value ? 'Yes' : 'No';
        }
        if ($value === null || $value === '' || $value === []) {
            return '(empty)';
        }
        $text = is_scalar($value) ? (string) $value : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return \Illuminate\Support\Str::limit(trim(strip_tags($text)), 160);
    };
@endphp

<p class="mb-5 max-w-3xl text-ink-soft">Every change made in this admin: who did it, what changed and when. Entries are added automatically and cannot be edited or removed. An administrator can restore an earlier version.</p>

<form method="get" class="mb-5 rounded-xl border border-brand-line bg-white p-4 sm:p-5">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-[2fr_1fr_1fr_1fr_1fr_1fr]">
        <label class="{{ $label }}">Search
            <input type="search" name="q" value="{{ request('q') }}" class="field-input mt-1 w-full font-normal" placeholder="Item name, field or value"></label>
        <label class="{{ $label }}">User
            <select name="user" class="field-input mt-1 w-full font-normal"><option value="">All</option>@foreach($users as $email => $name)<option value="{{ $email }}" @selected(request('user') === $email)>{{ $name ?: $email }}</option>@endforeach</select></label>
        <label class="{{ $label }}">Action
            <select name="action" class="field-input mt-1 w-full font-normal"><option value="">All</option>@foreach(\App\Models\ActivityLog::ACTIONS as $k => $v)<option value="{{ $k }}" @selected(request('action') === $k)>{{ $v }}</option>@endforeach</select></label>
        <label class="{{ $label }}">Item type
            <select name="area" class="field-input mt-1 w-full font-normal"><option value="">All</option>@foreach($areas as $a)<option value="{{ $a }}" @selected(request('area') === $a)>{{ $a }}</option>@endforeach</select></label>
        <label class="{{ $label }}">From
            <input type="date" name="from" value="{{ request('from') }}" class="field-input mt-1 w-full font-normal"></label>
        <label class="{{ $label }}">To
            <input type="date" name="to" value="{{ request('to') }}" class="field-input mt-1 w-full font-normal"></label>
    </div>
    <div class="mt-4 flex flex-wrap gap-2">
        <button class="btn btn-primary btn-sm">Filter</button>
        <a class="btn btn-outline btn-sm" href="{{ route('admin.history.index') }}">Clear</a>
    </div>
</form>

<div class="rounded-xl border border-brand-line bg-white p-4 sm:p-5">
    <p class="mb-2 text-sm text-ink-soft">{{ number_format($logs->total()) }} {{ \Illuminate\Support\Str::plural('entry', $logs->total()) }}</p>
    <div class="overflow-x-auto"><table class="w-full min-w-[56rem] text-sm">
        <thead><tr class="border-b-2 border-brand-line">
            <th class="{{ $th }} w-44">When (UTC)</th><th class="{{ $th }} w-40">Who</th><th class="{{ $th }} w-32">Action</th><th class="{{ $th }} w-64">Item</th><th class="{{ $th }}">What changed</th>
        </tr></thead>
        <tbody>
        @forelse($logs as $l)
            @php
                $changes = $l->changes ?? [];
                // moving to or from the Trash changes no field: say what happened
                if ($l->action === 'trashed') {
                    $changes = ['Trash' => ['Not in the Trash', 'In the Trash']];
                } elseif ($l->action === 'restored' && ! $changes) {
                    $changes = ['Trash' => ['In the Trash', 'Restored']];
                }
                $item = $l->subject_class === \App\Models\Setting::class
                    ? (\App\Support\History\Versions::SETTINGS[$l->subject_label][0] ?? $l->subject_label)
                    : $l->subject_label;
                // a permanently deleted record cannot come back
                $canOpen = $l->has_version && \App\Support\History\Restorer::restorableClass($l->subject_class)
                    && ! ($l->action === 'deleted' && in_array($l->subject_class, \App\Support\History\Versions::TRASHABLE, true));
                $role = \App\Models\AdminUser::ROLES[$roles[$l->admin_user_id] ?? ''] ?? null;
            @endphp
            <tr class="border-b border-brand-line align-top last:border-0">
                <td class="whitespace-nowrap px-3 py-4">{{ $l->created_at?->format('d M Y, H:i') }}</td>
                <td class="px-3 py-4" title="{{ trim($l->user_email.($l->ip ? ' · IP '.$l->ip : '')) }}">
                    {{ $l->user_name ?: ($l->user_email ?: 'Unknown') }}
                    @if($role)<span class="block text-ink-soft">{{ $role }}</span>@endif
                </td>
                <td class="px-3 py-4"><span class="inline-block whitespace-nowrap rounded-full px-3 py-1 text-xs font-bold {{ $badge($l->action) }}">{{ $l->actionLabel() }}</span></td>
                <td class="px-3 py-4">
                    @if($item)
                        <span class="block text-ink-soft">{{ $l->subject_type }}</span><span class="font-bold">{{ $item }}</span>
                    @else
                        {{ $l->summary }}
                        @if($l->ip)<span class="block text-xs text-ink-soft">IP {{ $l->ip }}</span>@endif
                    @endif
                </td>
                <td class="px-3 py-4">
                    @if($changes)
                        <details>
                            <summary class="cursor-pointer font-bold text-brand-blue underline">{{ count($changes) }} {{ \Illuminate\Support\Str::plural('change', count($changes)) }}</summary>
                            <table class="mt-2 w-full table-fixed text-sm">
                                <thead><tr class="border-b-2 border-brand-line"><th class="{{ $th }} !py-2 w-1/4">Field</th><th class="{{ $th }} !py-2">Before</th><th class="{{ $th }} !py-2">After</th></tr></thead>
                                <tbody>@foreach($changes as $field => [$old, $new])
                                    <tr class="border-b border-brand-line align-top">
                                        <th class="break-words px-3 py-1.5 text-left font-bold">{{ ucfirst(trim(str_replace(['_id', '_enc', '_'], ['', '', ' '], $field))) }}</th>
                                        @if($old === '(hidden)')
                                            <td class="px-3 py-1.5 text-ink-soft" colspan="2">changed (value hidden)</td>
                                        @else
                                            <td class="break-words px-3 py-1.5 text-brand-red-dark">{{ $show($field, $old) }}</td>
                                            <td class="break-words px-3 py-1.5 text-brand-blue">{{ $show($field, $new) }}</td>
                                        @endif
                                    </tr>
                                @endforeach</tbody>
                            </table>
                        </details>
                    @endif
                    @if($canOpen)
                        <div class="flex items-center gap-2 {{ $changes ? 'mt-3' : '' }}">
                            @unless($changes)<span class="text-ink-soft" aria-hidden="true">&mdash;</span>@endunless
                            <a class="btn btn-outline btn-compact whitespace-nowrap" href="{{ route('admin.history.show', $l->id) }}">{{ $isEditor ? 'View version' : 'Restore this version' }}</a>
                        </div>
                    @elseif(! $changes)
                        <span class="text-ink-soft">&mdash;</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-3 py-8 text-ink-soft">{{ request()->query() ? 'No entries match these filters.' : 'Nothing recorded yet. Changes made in the admin from now on will appear here.' }}</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="mt-4">{{ $logs->onEachSide(1)->links('admin.partials.pagination') }}</div>
</div>
@endsection
