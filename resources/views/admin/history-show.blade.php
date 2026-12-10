@extends('admin.layout')
@section('title', 'History entry')
@section('heading', 'History entry')
@section('actions')<a class="btn btn-outline btn-sm" href="{{ route('admin.history.index') }}">Back to History</a>@endsection

@section('content')
@php $canRestore = auth('admin')->user()->isAdministrator(); @endphp
<div class="mb-4 rounded-xl bg-white p-4 shadow">
    <p class="font-bold">{{ $log->summary }}</p>
    <p class="text-sm text-ink-soft">{{ $log->created_at?->format('d M Y, H:i') }} by {{ $log->user_name ?: ($log->user_email ?: 'Unknown') }}</p>
    @if($log->changes)
        @foreach($log->changes as $field => [$old, $new])
            @if($old === '(hidden)')<p class="mt-1 text-sm"><span class="font-bold">{{ str_replace('_', ' ', $field) }}:</span> changed (value hidden)</p>@endif
        @endforeach
    @endif
</div>

@if(count($sides) > 1)
    <nav class="mb-4 flex flex-wrap gap-2" aria-label="Which version">
        @foreach(['before' => 'The version before this change', 'after' => 'The version after this change'] as $key => $label)
            <a href="{{ route('admin.history.show', ['log' => $log->id, 'side' => $key]) }}" class="btn btn-sm {{ $side === $key ? 'btn-primary' : 'btn-outline' }}" @if($side === $key) aria-current="true" @endif>{{ $label }}</a>
        @endforeach
    </nav>
@endif

@foreach($preview['warnings'] as $warning)
    <p class="mb-3 rounded-lg border border-brand-gold bg-brand-gold/15 p-3 text-sm font-bold" role="alert">{{ $warning }}</p>
@endforeach

@if($preview['blocked'])
    <p class="rounded-xl bg-white p-4 text-ink-soft shadow">{{ $preview['blocked'] }}</p>
@elseif(! $preview['rows'] && ! $preview['warnings'])
    <p class="rounded-xl bg-white p-4 text-ink-soft shadow">The record is already the same as this version.</p>
@else
<form method="post" action="{{ route('admin.restore.store', ['log' => $log->id]) }}">
    @csrf
    <input type="hidden" name="side" value="{{ $side }}">
    <div class="overflow-x-auto rounded-xl bg-white shadow"><table class="w-full text-sm">
        <thead class="bg-brand-cream text-left"><tr>
            @if($canRestore)<th class="p-3 w-10"><span class="sr-only">Restore this field</span></th>@endif
            <th class="p-3 w-40">Field</th><th class="p-3 w-2/5">Now</th><th class="p-3 w-2/5">Version {{ $side === 'before' ? 'before' : 'after' }} this change</th>
        </tr></thead>
        <tbody>@forelse($preview['rows'] as $field => [$now, $then])
            <tr class="border-t align-top">
                @if($canRestore)<td class="p-3"><input type="checkbox" id="f-{{ $field }}" name="fields[]" value="{{ $field }}" checked class="size-4 accent-[var(--color-brand-navy)]"></td>@endif
                <th class="p-3 text-left font-bold"><label for="f-{{ $field }}">{{ ucfirst(str_replace('_', ' ', $field)) }}</label></th>
                <td class="p-3"><div class="max-h-60 overflow-auto whitespace-pre-wrap break-words rounded bg-brand-red/10 p-2">{{ $now }}</div></td>
                <td class="p-3"><div class="max-h-60 overflow-auto whitespace-pre-wrap break-words rounded bg-brand-sky-light p-2">{{ $then }}</div></td>
            </tr>
        @empty
            <tr><td colspan="4" class="p-4 text-ink-soft">No field differs.</td></tr>
        @endforelse</tbody>
    </table></div>

    @if($canRestore)
        <div class="mt-4 space-y-3 rounded-xl bg-white p-4 shadow">
            @if($preview['slug'] || $errors->has('new_slug'))
                <label class="block text-sm font-bold">The address "{{ $preview['slug'] ?? old('new_slug') }}" is used by another record. New slug
                    <input type="text" name="new_slug" value="{{ old('new_slug') }}" required class="field-input mt-1 max-w-md"></label>
            @endif
            <label class="flex items-start gap-2 text-sm"><input type="checkbox" name="confirm" value="1" required class="mt-0.5 size-4 accent-brand-red">
                I want to replace the ticked fields with this version.</label>
            <button class="btn btn-primary btn-sm">Restore this version</button>
        </div>
    @else
        <p class="mt-3 text-sm text-ink-soft">Only administrators can restore a version.</p>
    @endif
</form>
@endif
@endsection
