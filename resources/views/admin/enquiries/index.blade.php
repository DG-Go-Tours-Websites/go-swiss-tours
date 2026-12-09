@extends('admin.layout')
@section('title', 'Enquiries')
@section('heading', 'Enquiries')
@section('actions')<a class="btn btn-outline btn-sm" href="#export" onclick="document.getElementById('export').open = true">Export CSV</a>@endsection
@section('content')
@if(session('export_error'))<div class="mb-4 rounded-lg border border-brand-red bg-brand-red/10 p-3 font-bold text-brand-red-dark" role="alert">{{ session('export_error') }}</div>@endif
@error('to')<div class="mb-4 rounded-lg border border-brand-red bg-brand-red/10 p-3 font-bold text-brand-red-dark" role="alert">{{ $message }}</div>@enderror
@php $picked = array_filter((array) request('form')); @endphp
{{-- Export to CSV: a fold-out card with its own dates and one row per form (+ All forms). The search, status, source and form filters below
     also apply. App\Support\EnquiryExport; download with spinner: csvExport in admin.js (reads the From/To boxes here). --}}
@php $exportTotal = array_sum($exports); @endphp
<details id="export" data-export class="mb-5 rounded-xl border border-brand-line bg-white shadow-sm" @if(session('export_error')) open @endif>
    <summary class="cursor-pointer select-none px-6 py-5 font-bold">Export to CSV&hellip; <span class="font-normal text-ink-soft">(choose the dates and forms)</span></summary>
    <div class="px-6 pb-6">
        <div class="grid max-w-2xl gap-4 sm:grid-cols-2">
            <div><label class="field-label" for="x-from">From</label><input id="x-from" type="date" data-export-from value="{{ request('from') }}" class="field-input"></div>
            <div><label class="field-label" for="x-to">To</label><input id="x-to" type="date" data-export-to value="{{ request('to') }}" class="field-input"></div>
        </div>
        <p class="mt-4 text-sm text-ink-soft">Leave the dates empty to export everything. Each file has only the columns that form fills in. Counts are for the filters now applied.</p>
        <p class="mt-2 text-sm font-bold text-brand-red-dark" role="alert" x-data x-show="$store.csvError" x-text="$store.csvError" x-cloak></p>

        @php $rows = collect($exports)->map(fn ($n, $form) => [$forms[$form] ?? $form, $n, ['only' => $form]])->values()->push(['All forms', $exportTotal, ['group' => 'all']]); @endphp
        <ul class="mt-3 divide-y divide-brand-line overflow-hidden rounded-lg border border-brand-line">
            @foreach($rows as [$label, $count, $param])
                @php $all = isset($param['group']); @endphp
                <li @class(['flex items-center justify-between gap-4 px-4 py-2.5', 'bg-brand-cream' => $all])>
                    <p><span class="font-bold">{{ $label }}</span> <span class="text-ink-soft">{{ $count }} {{ Str::plural('enquiry', $count) }}</span></p>
                    <a href="{{ route('admin.enquiries.export', array_merge(request()->only(['q', 'status', 'source', 'form']), $param)) }}"
                       x-data="csvExport" @click.prevent="download()" :aria-busy="busy ? 'true' : 'false'" aria-label="Export {{ $label }} as CSV"
                       @class(['btn btn-sm inline-flex shrink-0 items-center gap-2', 'btn-primary' => $all, 'btn-outline' => ! $all, 'pointer-events-none opacity-50' => ! $count]) @if(! $count) aria-disabled="true" tabindex="-1" @endif>
                        <svg x-show="busy" x-cloak class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".25" stroke-width="3"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                        <span x-text="busy ? 'Preparing…' : 'Export CSV'">Export CSV</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</details>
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


<div class="mt-5 bg-white rounded-xl shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-brand-cream text-left"><tr><th class="p-3">Received</th><th class="p-3">Name</th><th class="p-3">Contact</th><th class="p-3">Form / package</th><th class="p-3">Source</th><th class="p-3">Status</th><th class="p-3">GHL</th></tr></thead>
        <tbody>
        @forelse($enquiries as $e)
            <tr class="border-t align-top">
                <td class="p-3 whitespace-nowrap">{{ $e->created_at->format('M j, Y H:i') }}</td>
                <td class="p-3"><a class="font-bold underline" href="{{ route('admin.enquiries.show', $e) }}">{{ $e->fullName() }}</a></td>
                <td class="p-3">{{ $e->email }}<br>{{ $e->phone_e164 }}</td>
                <td class="p-3">{{ $e->formLabel() }}@if($e->package_name)<br><span class="text-ink-soft">{{ $e->package_name }}</span>@endif</td>
                <td class="p-3">{{ $e->source }}</td>
                <td class="p-3"><span class="inline-block rounded-full px-2 py-0.5 font-bold {{ $e->status === 'new' ? 'bg-brand-gold' : 'bg-brand-sand' }}">{{ config('goswiss.statuses')[$e->status] ?? $e->status }}</span></td>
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
