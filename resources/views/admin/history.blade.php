@extends('admin.layout')
@section('title', 'History')
@section('heading', 'History')

@section('content')
<p class="mb-4 text-ink-soft max-w-3xl">Everything done in the admin: who added, changed, deleted or restored something, and when. Open a version to compare it with how things are now (administrators can restore it). Passwords, keys and tokens are never stored.</p>

<form method="get" class="mb-4 flex flex-wrap items-end gap-3 rounded-xl bg-white p-4 shadow">
    <label class="text-sm font-bold">Who
        <select name="user" class="field-input mt-1"><option value="">Everyone</option>@foreach($users as $email => $name)<option value="{{ $email }}" @selected(request('user') === $email)>{{ $name ?: $email }}</option>@endforeach</select></label>
    <label class="text-sm font-bold">What
        <select name="action" class="field-input mt-1"><option value="">Any action</option>@foreach(\App\Models\ActivityLog::ACTIONS as $k => $v)<option value="{{ $k }}" @selected(request('action') === $k)>{{ $v }}</option>@endforeach</select></label>
    <label class="text-sm font-bold">Area
        <select name="area" class="field-input mt-1"><option value="">All areas</option>@foreach($areas as $a)<option value="{{ $a }}" @selected(request('area') === $a)>{{ $a }}</option>@endforeach</select></label>
    <label class="text-sm font-bold">From <input type="date" name="from" value="{{ request('from') }}" class="field-input mt-1"></label>
    <label class="text-sm font-bold">To <input type="date" name="to" value="{{ request('to') }}" class="field-input mt-1"></label>
    <label class="text-sm font-bold">Search <input type="search" name="q" value="{{ request('q') }}" class="field-input mt-1" placeholder="Name or title"></label>
    <button class="btn btn-primary btn-sm">Filter</button>
    @if(request()->query())<a class="btn btn-outline btn-sm" href="{{ route('admin.history.index') }}">Clear</a>@endif
</form>

<div class="bg-white rounded-xl shadow overflow-x-auto"><table class="w-full text-sm">
    <thead class="bg-brand-cream text-left"><tr><th class="p-3 whitespace-nowrap">Date and time</th><th class="p-3">Who</th><th class="p-3">Action</th><th class="p-3">Details</th></tr></thead>
    <tbody>@forelse($logs as $l)
        <tr class="border-t align-top">
            <td class="p-3 whitespace-nowrap">{{ $l->created_at?->format('d M Y, H:i') }}</td>
            <td class="p-3"><span class="font-bold">{{ $l->user_name ?: ($l->user_email ?: 'Unknown') }}</span>@if($l->user_name && $l->user_email)<br><span class="text-xs text-ink-soft">{{ $l->user_email }}</span>@endif</td>
            <td class="p-3 whitespace-nowrap">{{ $l->actionLabel() }}@if($l->subject_type)<br><span class="text-xs text-ink-soft">{{ $l->subject_type }}</span>@endif</td>
            <td class="p-3">
                {{ $l->summary }}
                @if($l->has_version && \App\Support\History\Restorer::restorableClass($l->subject_class))
                    <a class="ml-2 text-xs font-bold underline" href="{{ route('admin.history.show', $l->id) }}">{{ auth('admin')->user()->isEditor() ? 'View version' : 'Compare and restore' }}</a>
                @endif
                @if($l->changes)
                    <details class="mt-1 text-xs"><summary class="cursor-pointer font-bold underline">See what changed</summary>
                        <ul class="mt-1 space-y-1">@foreach($l->changes as $field => [$old, $new])
                            @php $show = fn ($v) => $v === null || $v === '' || $v === [] ? '(empty)' : \Illuminate\Support\Str::limit(trim(strip_tags(is_scalar($v) ? (string) $v : json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))), 160); @endphp
                            <li><span class="font-bold">{{ str_replace('_', ' ', $field) }}:</span> @if($old === '(hidden)')changed (value hidden)@else<span class="text-ink-soft line-through">{{ $show($old) }}</span> &rarr; {{ $show($new) }}@endif</li>
                        @endforeach</ul></details>
                @endif
                @if($l->ip)<span class="mt-1 block text-xs text-ink-soft">IP {{ $l->ip }}</span>@endif
            </td>
        </tr>
    @empty<tr><td colspan="4" class="p-6 text-ink-soft">Nothing recorded yet. Changes made in the admin from now on will appear here.</td></tr>@endforelse</tbody></table></div>
<div class="mt-4">{{ $logs->onEachSide(1)->links('admin.partials.pagination') }}</div>
@endsection
