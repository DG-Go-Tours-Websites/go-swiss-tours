@extends('admin.layout')
@section('title', 'Enquiries')
@section('heading', 'Enquiries')
@section('content')
@if(session('export_error'))<div class="mb-4 rounded-lg border border-brand-red bg-red-50 p-3 font-bold text-brand-red-dark" role="alert">{{ session('export_error') }}</div>@endif
@error('to')<div class="mb-4 rounded-lg border border-brand-red bg-red-50 p-3 font-bold text-brand-red-dark" role="alert">{{ $message }}</div>@enderror
@php $picked = array_filter((array) request('form')); @endphp
<form method="GET" class="bg-white rounded-xl shadow p-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-6 items-end">
    <div class="lg:col-span-2"><label class="field-label" for="q">Search</label><input id="q" name="q" value="{{ request('q') }}" class="field-input" placeholder="Name, email, phone, package"></div>
    <div><label class="field-label" for="status">Status</label>
        <select id="status" name="status" class="field-input"><option value="">All</option>@foreach(config('goswiss.statuses') as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div><label class="field-label" for="source">Source</label>
        <select id="source" name="source" class="field-input"><option value="">All</option>@foreach($sources as $s)<option @selected(request('source') === $s)>{{ $s }}</option>@endforeach</select></div>
    <div><label class="field-label" for="form">Form</label>
        <select id="form" name="form[]" class="field-input"><option value="">All forms</option>@foreach($forms as $k => $label)<option value="{{ $k }}" @selected(in_array($k, $picked, true))>{{ $label }}</option>@endforeach</select></div>
    <div><label class="field-label" for="from">From</label><input id="from" type="date" name="from" value="{{ request('from') }}" class="field-input"></div>
    <div><label class="field-label" for="to">To</label><input id="to" type="date" name="to" value="{{ request('to') }}" class="field-input"></div>
    <div class="sm:col-span-2 lg:col-span-6 flex gap-2"><button class="btn btn-primary btn-sm">Filter</button><a class="btn btn-outline btn-sm" href="{{ route('admin.enquiries.index') }}">Reset</a></div>
</form>

{{-- Export to CSV: one button per form, using the filters and search above (App\Support\EnquiryExport; loading state: csvExport in admin.js) --}}
@php $filtering = collect(request()->only(['q', 'status', 'source', 'from', 'to']))->filter()->isNotEmpty() || $picked; @endphp
<section class="mt-5 rounded-xl bg-white p-4 shadow" aria-labelledby="export-title">
    <h2 id="export-title" class="font-bold">Export to CSV</h2>
    <p class="mt-1 text-sm text-ink-soft">{{ $filtering ? 'Only the enquiries matching the filters and search above are exported.' : 'No filter applied: every enquiry of the form is exported.' }} The file opens in Excel, Numbers and Google Sheets.</p>
    <div class="mt-3 flex flex-wrap gap-2">
        @foreach($exports as $key => $count)
            <a href="{{ route('admin.enquiries.export', array_merge(request()->only(['q', 'status', 'source', 'from', 'to', 'form']), ['group' => $key])) }}"
               x-data="csvExport" @click.prevent="download()" :aria-busy="busy ? 'true' : 'false'"
               @class(['btn btn-sm inline-flex items-center gap-2', 'btn-outline' => $count, 'btn-outline pointer-events-none opacity-50' => ! $count]) @if(! $count) aria-disabled="true" tabindex="-1" @endif>
                <svg x-show="busy" x-cloak class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".25" stroke-width="3"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                <svg x-show="!busy" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m0 0-4-4m4 4 4-4M4 17v3h16v-3"/></svg>
                <span x-text="busy ? 'Preparing file…' : $el.dataset.label" data-label="Export {{ \App\Support\EnquiryExport::label($key) }} ({{ $count }})">Export {{ \App\Support\EnquiryExport::label($key) }} ({{ $count }})</span>
            </a>
        @endforeach
    </div>
    <p class="mt-2 text-sm font-bold text-brand-red-dark" role="alert" x-data x-text="$store.csvError"></p>
</section>

<div class="mt-5 bg-white rounded-xl shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left"><tr><th class="p-3">Received</th><th class="p-3">Name</th><th class="p-3">Contact</th><th class="p-3">Form / package</th><th class="p-3">Source</th><th class="p-3">Status</th><th class="p-3">GHL</th></tr></thead>
        <tbody>
        @forelse($enquiries as $e)
            <tr class="border-t align-top">
                <td class="p-3 whitespace-nowrap">{{ $e->created_at->format('M j, Y H:i') }}</td>
                <td class="p-3"><a class="font-bold underline" href="{{ route('admin.enquiries.show', $e) }}">{{ $e->fullName() }}</a></td>
                <td class="p-3">{{ $e->email }}<br>{{ $e->phone_e164 }}</td>
                <td class="p-3">{{ $e->formLabel() }}@if($e->package_name)<br><span class="text-ink-soft">{{ $e->package_name }}</span>@endif</td>
                <td class="p-3">{{ $e->source }}</td>
                <td class="p-3"><span class="inline-block rounded-full px-2 py-0.5 font-bold {{ $e->status === 'new' ? 'bg-brand-gold' : 'bg-gray-200' }}">{{ config('goswiss.statuses')[$e->status] ?? $e->status }}</span></td>
                <td class="p-3">{{ $e->ghl_status }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="p-6 text-ink-soft">No enquiries match.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $enquiries->links() }}</div>
@endsection
