<?php

namespace App\Support;

use App\Models\Enquiry;
use App\Models\QuizStep;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/**
 * Per-form CSV exports for Admin > Enquiries. One export per form group (the same grouping as the Google Sheet tabs), each with
 * that form's own fields plus the submission date/time and the status. Streamed in chunks (no memory or time limit problems with
 * large lists), UTF-8 with a BOM so Excel shows accents and non-English text, values starting with = + - @ prefixed with '
 * (spreadsheet formula injection).
 */
class EnquiryExport
{
    /** key => [label, form_names]. Forms not listed here fall into "other". */
    public const GROUPS = [
        'quiz' => ['Quiz form', ['hero_quiz']],
        'quote' => ['Quote form', ['header_modal', 'package_quote']],
        'question' => ['Ask a question form', ['package_question']],
        'contact' => ['Contact form', ['contact']],
        'other' => ['Other forms', []],
    ];

    public static function label(string $group): string
    {
        return self::GROUPS[$group][0] ?? $group;
    }

    /** Limits a query to one group's forms. */
    public static function scope(Builder $query, string $group): Builder
    {
        $known = collect(self::GROUPS)->pluck(1)->flatten()->all();

        return $group === 'other' ? $query->whereNotIn('form_name', $known) : $query->whereIn('form_name', self::GROUPS[$group][1]);
    }

    /** e.g. quiz-form-enquiries-2026-12-08.csv */
    public static function filename(string $group): string
    {
        return Str::slug(self::label($group)).'-enquiries-'.now()->format('Y-m-d').'.csv';
    }

    /** header => value callback, in column order. */
    public static function columns(string $group): array
    {
        $tz = config('app.timezone');
        $cols = [
            "Submitted ({$tz})" => fn (Enquiry $e) => $e->created_at?->format('Y-m-d H:i:s'),
            'Status' => fn (Enquiry $e) => config('goswiss.statuses')[$e->status] ?? $e->status,
        ];
        if (in_array($group, ['quote', 'other'], true)) {
            $cols['Form'] = fn (Enquiry $e) => $e->formLabel();
        }
        $cols += [
            'First name' => fn (Enquiry $e) => $e->first_name,
            'Last name' => fn (Enquiry $e) => $e->last_name,
            'Email' => fn (Enquiry $e) => $e->email,
            'Phone' => fn (Enquiry $e) => $e->phone_e164,
            'Country' => fn (Enquiry $e) => $e->country_code ? (Countries::all()[$e->country_code][0] ?? $e->country_code) : null,
        ];

        if ($group === 'quiz') {
            // one column per survey question (main and Rail Tours sets share keys), named like the Google Sheet columns
            $keys = QuizStep::orderBy('quiz')->orderBy('sort')->pluck('key')->unique()->values()->all();
            foreach ($keys as $key) {
                $cols[self::title($key)] = fn (Enquiry $e) => $e->quiz_answers[$key] ?? null;
            }
            // answers to questions deleted since (Admin > Hero quiz) stay in the file
            $cols['Other answers'] = fn (Enquiry $e) => collect($e->quiz_answers ?: [])->except($keys)->map(fn ($v, $k) => self::title($k).': '.$v)->implode('; ');
            $cols['Preferred travel date'] = fn (Enquiry $e) => $e->travel_date;
            $cols['Special request'] = fn (Enquiry $e) => $e->special_request;
        } elseif ($group === 'quote' || $group === 'other') {
            $cols += [
                'Package' => fn (Enquiry $e) => $e->package_name,
                'Season' => fn (Enquiry $e) => $e->time_of_year,
                'Group size' => fn (Enquiry $e) => $e->group_size,
                'Nights' => fn (Enquiry $e) => $e->nights,
                'Preferred travel date' => fn (Enquiry $e) => $e->travel_date,
                'Message' => fn (Enquiry $e) => $e->special_request,
            ];
        } elseif ($group === 'question') {
            $cols += [
                'Package' => fn (Enquiry $e) => $e->package_name,
                'Preferred travel date' => fn (Enquiry $e) => $e->travel_date,
                'Question' => fn (Enquiry $e) => $e->special_request,
            ];
        } else { // contact
            $cols += [
                'Preferred travel date' => fn (Enquiry $e) => $e->travel_date,
                'Message' => fn (Enquiry $e) => $e->special_request,
            ];
        }

        return $cols + [
            'Page' => fn (Enquiry $e) => $e->page_url,
            'Source' => fn (Enquiry $e) => $e->source,
        ];
    }

    /** Writes the CSV to php://output, reading the rows 500 at a time (newest first). */
    public static function stream(Builder $query, string $group): void
    {
        @set_time_limit(0);
        $cols = self::columns($group);
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");   // BOM: Excel then reads the file as UTF-8
        self::put($out, array_keys($cols));
        foreach ($query->reorder()->lazyByIdDesc(500) as $e) {
            self::put($out, array_map(fn ($get) => self::cell($get($e)), $cols));
        }
        fclose($out);
    }

    private static function put($out, array $row): void
    {
        fputcsv($out, $row, ',', '"', '', "\r\n");
    }

    private static function cell($v): string
    {
        $v = is_bool($v) ? ($v ? 'yes' : 'no') : (is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string) $v);

        return preg_match('/^[=+\-@\t\r]/', $v) ? "'".$v : $v;
    }

    private static function title(string $key): string
    {
        return Str::of($key)->replace(['_', '-'], ' ')->trim()->lower()->ucfirst()->toString();
    }
}
