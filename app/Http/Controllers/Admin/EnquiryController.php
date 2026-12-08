<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SyncEnquiryToGhl;
use App\Models\Enquiry;
use App\Services\Ghl\GhlClient;
use App\Support\EnquiryExport;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    private function filtered(Request $request)
    {
        return Enquiry::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $request->input('q')).'%';
                $q->where(fn ($w) => $w->where('first_name', 'like', $term)->orWhere('last_name', 'like', $term)
                    ->orWhere('email', 'like', $term)->orWhere('phone_e164', 'like', $term)->orWhere('package_name', 'like', $term));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('source'), fn ($q) => $q->where('source', $request->input('source')))
            ->when(array_filter((array) $request->input('form')), fn ($q) => $q->whereIn('form_name', array_filter((array) $request->input('form'))))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->input('to')))
            ->latest();
    }

    public function index(Request $request)
    {
        return view('admin.enquiries.index', [
            'enquiries' => $this->filtered($request)->paginate(25)->withQueryString(),
            'sources' => Enquiry::whereNotNull('source')->distinct()->orderBy('source')->pluck('source'),
            'forms' => $this->formOptions(),
            // export rows: form_name => how many enquiries its file would hold with the current filters (forms with none are left out)
            'exports' => $this->filtered($request)->reorder()->toBase()->selectRaw('form_name, count(*) as n')->groupBy('form_name')
                ->pluck('n', 'form_name')->map(fn ($n) => (int) $n)->sortKeysUsing(fn ($a, $b) => $this->formOrder($a) <=> $this->formOrder($b))->all(),
        ]);
    }

    public function show(Enquiry $enquiry, GhlClient $ghl)
    {
        return view('admin.enquiries.show', ['e' => $enquiry->load('package'), 'ghlOn' => $ghl->enabled()]);
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(config('goswiss.statuses')))],
            'internal_notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $enquiry->update($data);

        return back()->with('status', 'Enquiry updated.');
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('status', 'Enquiry deleted.');
    }

    public function retryGhl(Enquiry $enquiry, GhlClient $ghl)
    {
        if (! $ghl->enabled()) {
            return back()->withErrors(['ghl' => 'GoHighLevel is switched off: GHL_API_TOKEN / GHL_LOCATION_ID are empty in .env.']);
        }
        $enquiry->update(['ghl_status' => 'pending', 'ghl_error' => null]);
        try {
            SyncEnquiryToGhl::dispatch($enquiry->id);
        } catch (\Throwable $e) {
            // The job records its own failure on the enquiry.
        }

        return back()->with('status', 'GoHighLevel sync queued. Refresh in a moment to see the result.');
    }

    /** Sends this enquiry to the Google Sheet right now (synchronously) so the result shows straight away. */
    public function retrySheet(Enquiry $enquiry, \App\Services\SheetsService $sheets)
    {
        if (! $sheets->enabled()) {
            return back()->withErrors(['sheet' => 'Google Sheets is off or has no URL saved. Check Admin > Google Sheets.']);
        }
        try {
            $sheets->send($sheets->row($enquiry), \App\Services\SheetsService::tabFor($enquiry->form_name));
            $enquiry->update(['sheet_status' => 'synced', 'sheet_error' => null, 'sheet_synced_at' => now()]);
        } catch (\Throwable $e) {
            $enquiry->update(['sheet_status' => 'failed', 'sheet_error' => mb_substr($e->getMessage(), 0, 500)]);

            return back()->withErrors(['sheet' => $e->getMessage()]);
        }

        return back()->with('status', 'Row added to the Google Sheet.');
    }

    /** Configured forms first, in config order; unknown ones after. */
    private function formOrder(string $form): int
    {
        $i = array_search($form, array_keys(config('goswiss.form_names')), true);

        return $i === false ? 999 : $i;
    }

    /** form_name => label, for every form that is configured or already has enquiries. */
    private function formOptions(): array
    {
        $forms = config('goswiss.form_names');
        foreach (Enquiry::query()->distinct()->pluck('form_name') as $name) {
            $forms[$name] ??= $name;
        }

        return $forms;
    }

    /** One form group's enquiries as CSV (App\Support\EnquiryExport), limited by the filters and search applied to the list. */
    public function export(Request $request)
    {
        $request->validate([
            'group' => ['required_without:only', 'nullable', 'in:'.implode(',', array_keys(EnquiryExport::GROUPS))],
            'from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from'],
            'form' => ['nullable', 'array'], 'form.*' => ['nullable', 'string', 'max:60'], 'only' => ['nullable', 'string', 'max:60'],
            'status' => ['nullable', 'string', 'max:30'], 'source' => ['nullable', 'string', 'max:100'], 'q' => ['nullable', 'string', 'max:100'],
        ], ['to.after_or_equal' => 'The end date must be on or after the start date.']);

        // ?only=<form_name> exports one form (with its group's columns); otherwise ?group= picks the group
        $only = $request->input('only');
        $group = $only ? EnquiryExport::groupFor($only) : $request->input('group');
        $label = $only ? ($this->formOptions()[$only] ?? $only) : null;
        $query = $only ? $this->filtered($request)->where('form_name', $only) : EnquiryExport::scope($this->filtered($request), $group);
        if (! (clone $query)->exists()) {
            $message = 'No '.($label ?? EnquiryExport::label($group)).' enquiries match the current filters, so there is nothing to export.';

            return $request->expectsJson() ? response()->json(['message' => $message], 404) : back()->with('export_error', $message);
        }

        return response()->streamDownload(fn () => EnquiryExport::stream($query, $group), EnquiryExport::filename($group, $label), [
            'Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'no-store', 'X-Accel-Buffering' => 'no',
        ]);
    }
}
