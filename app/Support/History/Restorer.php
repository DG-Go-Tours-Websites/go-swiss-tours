<?php

namespace App\Support\History;

use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\LoginSecurityController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SnippetController;
use App\Http\Controllers\Admin\TaxonomyController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Models\ActivityLog;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Media;
use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\QuizOption;
use App\Models\QuizStep;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Models\TravelStyle;
use App\Models\CodeSnippet;
use App\Services\ImageService;
use App\Support\Html;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Puts an earlier version back (from History or the Trash). Restored values go through the same validation
 * rules and HTML sanitiser as a normal save; missing photos and deleted related records are left out with
 * a warning; a taken slug needs a new one. Every restore is itself recorded, so it can be undone.
 */
class Restorer
{
    /** Rich-text columns that are cleaned by Html::clean() on every save. */
    private const RICH = [Package::class => ['description'], TourType::class => ['description'], Destination::class => ['description'],
        TravelStyle::class => ['description'], Page::class => ['content'], Post::class => ['body']];

    /** Fields that hold ids of other records. */
    private const REFERENCES = [
        'tour_type_id' => TourType::class, 'destination_id' => Destination::class, 'travel_style_id' => TravelStyle::class,
        'featured_destinations' => Destination::class, 'travel_styles' => TravelStyle::class,
        'featured_packages' => Package::class, 'packages' => Package::class,
    ];

    /** Only these fields can be restored (others are structural). Classes not listed restore every snapshot field. */
    private const ONLY = [Media::class => ['alt'], Page::class => ['title', 'content', 'data', 'seo_title', 'meta_description', 'noindex', 'og_image']];

    public static function restorableClass(?string $class): bool
    {
        return $class === Setting::class || $class === Page::class || in_array($class, Versions::TRASHABLE, true);
    }

    public static function find(string $class, int|string|null $id): ?Model
    {
        return $id === null ? null : $class::query()->withoutGlobalScopes()->find($id);
    }

    /**
     * What restoring the "before" or "after" side of a history entry would do.
     *
     * @return array{blocked: ?string, rows: array, warnings: string[], slug: ?string}
     */
    public static function preview(ActivityLog $log, string $side): array
    {
        $result = ['blocked' => null, 'rows' => [], 'warnings' => [], 'slug' => null];
        $target = $side === 'after' ? $log->after : $log->before;
        $class = $log->subject_class;
        if (! $target || ! self::restorableClass($class)) {
            return ['blocked' => 'This entry has no version that can be restored.'] + $result;
        }

        if ($class === Setting::class) {
            $current = Versions::readSettings($log->subject_label)['data'];
            $record = null;
        } else {
            $record = self::find($class, $log->subject_id);
            if (! $record) {
                return ['blocked' => 'This record was permanently deleted, so it cannot be restored.'] + $result;
            }
            $current = Versions::of($record)['data'];
        }

        $trashed = $record && $record->getAttribute('deleted_at') !== null;
        [$clean, $warnings] = self::scrub($target, $current, $record);
        foreach (self::fields($class, $target) as $field) {
            $old = $current[$field] ?? null;
            $new = $clean[$field] ?? null;
            if (! Versions::same($old, $new)) {
                $result['rows'][$field] = [self::readable($field, $old), self::readable($field, $new)];
            }
        }
        if ($trashed) {
            $warnings[] = 'This record is in the Trash. Restoring takes it out of the Trash.';
        }
        $slug = ($trashed ? ($current['slug'] ?? null) : null);
        $slug = isset($result['rows']['slug']) ? ($clean['slug'] ?? null) : $slug;
        if ($slug && self::slugTaken($class, $slug, $record?->getKey())) {
            $result['slug'] = $slug;
        }
        $result['warnings'] = $warnings;

        return $result;
    }

    /**
     * Restores the chosen fields of one side of a history entry.
     *
     * @return string[] warnings
     */
    public static function restore(ActivityLog $log, string $side, array $selected, ?string $newSlug = null): array
    {
        $preview = self::preview($log, $side);
        if ($preview['blocked']) {
            throw ValidationException::withMessages(['restore' => $preview['blocked']]);
        }
        $class = $log->subject_class;
        $target = $side === 'after' ? $log->after : $log->before;
        $selected = array_values(array_intersect($selected, array_keys($preview['rows'])));
        $record = $class === Setting::class ? null : self::find($class, $log->subject_id);
        $trashed = $record && $record->getAttribute('deleted_at') !== null;
        if (! $selected && ! $trashed) {
            throw ValidationException::withMessages(['restore' => 'Nothing to restore: tick at least one field that differs.']);
        }

        $current = $record ? Versions::of($record)['data'] : Versions::readSettings($log->subject_label)['data'];
        [$clean, $warnings] = self::scrub($target, $current, $record);
        $values = Arr::only($clean, $selected);

        if (filled($newSlug) && $record && array_key_exists('slug', $current)) {
            $values['slug'] = Str::slug($newSlug);
        }
        $slug = $values['slug'] ?? ($trashed ? ($current['slug'] ?? null) : null);
        if ($slug && self::slugTaken($class, $slug, $record?->getKey())) {
            throw ValidationException::withMessages(['new_slug' => 'The address (slug) "'.$slug.'" is already used by another record. Enter a new slug.']);
        }

        $values = self::sanitise($class, $values);
        $errors = self::validator($class, $values, $values + $current)->errors()->all();
        if ($errors) {
            throw ValidationException::withMessages(['restore' => $errors]);
        }

        if ($class === Setting::class) {
            Versions::settings($log->subject_label, function () use ($values) {
                foreach ($values as $key => $value) {
                    Setting::put($key, $value === null ? null : (string) $value);
                }
            }, 'restored', $log);
        } else {
            Versions::save($record, fn () => self::apply($record, $values), 'restored', $log);
        }

        return $warnings;
    }

    /**
     * Takes a record out of the Trash. Missing photos and links are removed; if the record no longer passes
     * the normal validation, it comes back hidden (unpublished / inactive) with the reasons.
     *
     * @return string[] warnings
     */
    public static function untrash(Model $record, ?string $newSlug = null): array
    {
        $class = $record::class;
        $current = Versions::of($record)['data'];
        [$clean, $warnings] = self::scrub($current, $current, $record);

        $values = array_filter($clean, fn ($v, $k) => ! Versions::same($v, $current[$k] ?? null), ARRAY_FILTER_USE_BOTH);
        if (filled($newSlug) && array_key_exists('slug', $current)) {
            $values['slug'] = Str::slug($newSlug);
        }
        $slug = $values['slug'] ?? ($current['slug'] ?? null);
        if ($slug && self::slugTaken($class, $slug, $record->getKey())) {
            throw ValidationException::withMessages(['new_slug' => 'The address (slug) "'.$slug.'" is already used by another record. Enter a new slug.']);
        }

        $rich = Arr::only($current, self::RICH[$class] ?? []);
        $values = self::sanitise($class, $values + $rich);

        $merged = $values + $current;
        $validator = self::validator($class, Arr::only($merged, self::fields($class, $current)), $merged);
        $errors = $validator->errors()->all();
        // imported content can be longer than the form allows: it was already live, so that alone only warns
        $onlyLength = $errors && collect($validator->failed())->every(fn ($rules) => array_keys($rules) === ['Max']);
        if ($onlyLength) {
            $warnings[] = 'Some text is longer than the form allows. Shorten it the next time you edit: '.implode(' ', array_slice($errors, 0, 5));
            $errors = [];
        }
        // a published record needs a live tour type
        if ($class === Package::class && ! TourType::whereKey($merged['tour_type_id'] ?? 0)->exists()) {
            $errors[] = 'Its tour type is missing or in the Trash. Restore the tour type or choose another one.';
        }
        if ($errors) {
            foreach (['is_published', 'is_featured', 'is_active'] as $flag) {
                if (array_key_exists($flag, $current)) {
                    $values[$flag] = false;
                }
            }
            $warnings[] = 'Restored as hidden. Check it before publishing: '.implode(' ', array_slice($errors, 0, 5));
        }

        Versions::save($record, fn () => self::apply($record, $values), 'restored');

        return $warnings;
    }

    /** Deletes a trashed record for good. Returns why it could not be done, or null. */
    public static function purge(Model $record, bool $system = false): ?string
    {
        if (($record instanceof TourType || $record instanceof Destination)) {
            $column = $record instanceof TourType ? 'tour_type_id' : 'destination_id';
            if (DB::table('packages')->where($column, $record->getKey())->exists()) {
                return 'Packages (possibly in the Trash) still use it. Move or delete them first.';
            }
        }
        if ($record instanceof Media && $record->isInUse()) {
            return 'The photo is still used, perhaps by a record in the Trash.';
        }

        Versions::save($record, function () use ($record) {
            if ($record instanceof Media) {
                app(ImageService::class)->delete($record);
            } else {
                $record->forceDelete();
            }
        }, 'deleted', null, $system);

        return null;
    }

    // ---- helpers -------------------------------------------------------------------------------------------------

    /** @return string[] the snapshot fields that may be restored */
    private static function fields(string $class, array $snapshot): array
    {
        $fields = array_keys($snapshot);

        return isset(self::ONLY[$class]) ? array_values(array_intersect($fields, self::ONLY[$class])) : $fields;
    }

    private static function slugTaken(string $class, string $slug, int|string|null $ignore): bool
    {
        return $class !== Setting::class
            && $class::query()->withoutGlobalScopes()->where('slug', $slug)->when($ignore, fn ($q) => $q->whereKeyNot($ignore))->exists();
    }

    /**
     * Removes references to photos and records that no longer exist.
     *
     * @return array{0: array, 1: string[]} the cleaned values and one warning per problem
     */
    private static function scrub(array $values, array $current, ?Model $record): array
    {
        $warnings = [];

        foreach (self::REFERENCES as $field => $model) {
            if (! array_key_exists($field, $values)) {
                continue;
            }
            $name = strtolower(ActivityLog::TYPES[$model]);
            if (is_array($values[$field])) {
                $live = $model::query()->whereKey($values[$field])->pluck('id')->map(fn ($v) => (int) $v)->all();
                if ($gone = count(array_diff($values[$field], $live))) {
                    $warnings[] = $gone.' linked '.Str::plural($name, $gone).' no longer '.($gone === 1 ? 'exists' : 'exist').' (deleted or in the Trash) and will be left out.';
                    $values[$field] = array_values(array_intersect($values[$field], $live));
                }
            } elseif ($values[$field] && ! $model::query()->whereKey($values[$field])->exists()) {
                $warnings[] = 'The linked '.$name.' no longer exists (deleted or in the Trash).';
                // a package must keep a tour type; other links can be empty
                $values[$field] = $field === 'tour_type_id' && $record instanceof Package ? ($current[$field] ?? null) : null;
            }
        }

        $missing = [];
        $walk = function (mixed $v) use (&$walk, &$missing) {
            if (is_string($v) && str_starts_with($v, 'media/')) {
                if (self::photoExists($v)) {
                    return $v;
                }
                $missing[$v] = true;

                return null;
            }
            if (! is_array($v)) {
                return $v;
            }
            $list = array_is_list($v);
            $out = [];
            foreach ($v as $k => $item) {
                // a gallery row without its photo is dropped as a whole
                if (is_array($item) && isset($item['path']) && ! self::photoExists($item['path'])) {
                    $missing[$item['path']] = true;

                    continue;
                }
                $new = $walk($item);
                if ($new === null && $list && $item !== null) {
                    continue;
                }
                $out[$k] = $new;
            }

            return $list ? array_values($out) : $out;
        };
        // a photo's own file path is not a reference
        if (! $record instanceof Media) {
            $values = $walk($values);
        } elseif (! self::photoExists($record->path)) {
            $missing[$record->path] = true;
        }
        if ($missing) {
            $warnings[] = 'Missing '.Str::plural('photo', count($missing)).' (deleted from the Media library): '
                .implode(', ', array_map('basename', array_slice(array_keys($missing), 0, 5))).(count($missing) > 5 ? ' and more' : '').'.';
        }

        return [$values, $warnings];
    }

    private static function photoExists(string $path): bool
    {
        $media = Media::forPath($path);

        return $media && Storage::disk('public')->exists($path.'-'.max($media->widths).'.webp');
    }

    private static function sanitise(string $class, array $values): array
    {
        foreach (self::RICH[$class] ?? [] as $field) {
            if (isset($values[$field])) {
                $values[$field] = Html::clean($values[$field]);
            }
        }

        return $values;
    }

    /** The same rules as the admin form, applied to the fields being restored. */
    private static function validator(string $class, array $values, array $merged): \Illuminate\Validation\Validator
    {
        $input = self::asForm($class, $values);
        $all = self::asForm($class, $merged);
        $rules = match ($class) {
            Package::class => PackageController::rules($all),
            TourType::class, Destination::class, TravelStyle::class => TaxonomyController::rules(),
            Page::class => PageController::rules(),
            Post::class => PostController::rules(),
            Testimonial::class => TestimonialController::rules(),
            Faq::class => FaqController::rules(),
            TeamMember::class => TeamController::rules(),
            QuizStep::class => QuizController::stepRules(),
            CodeSnippet::class => SnippetController::rules(),
            Media::class => ['alt' => ['required', 'string', 'max:200']],
            Setting::class => SettingController::rules() + MaintenanceController::settingRules() + LoginSecurityController::settingRules(),
            default => [],
        };
        $rules = array_filter($rules, fn ($key) => array_key_exists(Str::before($key, '.'), $input), ARRAY_FILTER_USE_KEY);

        return Validator::make($all, $rules);
    }

    /** Snapshot values in the shape the admin form posts them. */
    private static function asForm(string $class, array $values): array
    {
        if ($class === Package::class) {
            if (array_key_exists('inclusion_groups', $values) || array_key_exists('inclusions', $values)) {
                $values['inclusions'] = PackageController::groupsText(new Package(Arr::only($values, ['inclusions', 'inclusion_groups'])));
            }
            if (array_key_exists('day_highlights', $values)) {
                $values['day_highlights'] = PackageController::daysText(new Package(['day_highlights' => $values['day_highlights']]));
            }
            foreach (['exclusions', 'accommodations', 'route'] as $field) {
                if (array_key_exists($field, $values)) {
                    $values[$field] = implode("\n", (array) $values[$field]);
                }
            }
        }
        foreach (['featured_packages', 'packages'] as $field) {
            if (array_key_exists($field, $values) && $class !== Package::class) {
                $values['package_ids'] = $values[$field];
            }
        }

        return $values;
    }

    /** Writes the values (columns and related rows) to the record, taking it out of the Trash if needed. */
    private static function apply(Model $record, array $values): void
    {
        $relations = ['images', 'faqs', 'featured_destinations', 'travel_styles', 'options', 'featured_packages', 'packages'];
        $record->forceFill(Arr::except($values, $relations));
        if ($record->getAttribute('deleted_at') !== null) {
            $record->restore(); // saves the filled columns too
        } else {
            $record->save();
        }

        foreach (Arr::only($values, $relations) as $name => $rows) {
            $rows ??= [];
            match ($name) {
                'images' => self::replaceImages($record, $rows),
                'faqs' => self::replaceFaqs($record, $rows),
                'options' => self::replaceOptions($record, $rows),
                'featured_destinations' => $record->featuredDestinations()->sync($rows),
                'travel_styles' => $record->travelStyles()->sync($rows),
                'featured_packages' => $record->featuredPackages()->sync($rows),
                'packages' => $record->packages()->sync($rows),
            };
        }
    }

    private static function replaceImages(Package $package, array $rows): void
    {
        $package->images()->delete();
        foreach ($rows as $row) {
            $package->images()->create($row);
        }
    }

    private static function replaceFaqs(Package $package, array $rows): void
    {
        Faq::withTrashed()->where('package_id', $package->id)->forceDelete();
        foreach ($rows as $row) {
            Faq::create(['package_id' => $package->id] + $row);
        }
    }

    private static function replaceOptions(QuizStep $step, array $rows): void
    {
        $keep = [];
        foreach ($rows as $row) {
            $attributes = Arr::except($row, ['id']);
            $option = QuizOption::where('quiz_step_id', $step->id)->find($row['id'] ?? 0);
            $option ? $option->update($attributes) : $option = QuizOption::create($attributes + ['quiz_step_id' => $step->id]);
            $keep[] = $option->id;
        }
        $step->options()->whereNotIn('id', $keep)->delete();
    }

    /** A value as shown in the side-by-side comparison. */
    private static function readable(string $field, mixed $value): string
    {
        if ($value === null || $value === '' || $value === []) {
            return '(empty)';
        }
        if (is_bool($value)) {
            return $value ? 'Yes' : 'No';
        }
        if (isset(self::REFERENCES[$field])) {
            $model = self::REFERENCES[$field];
            $names = $model::query()->withoutGlobalScopes()->whereKey((array) $value)->get()->keyBy('id');

            return collect((array) $value)->map(fn ($id) => $names[$id]->name ?? $names[$id]->title ?? "#{$id} (deleted)")->implode("\n");
        }
        if (is_array($value)) {
            return json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return (string) $value;
    }
}
