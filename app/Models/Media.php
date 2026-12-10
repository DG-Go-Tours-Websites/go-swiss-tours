<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use \App\Concerns\LogsActivity;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $guarded = [];

    protected $casts = ['widths' => 'array'];

    private static ?array $byPath = null;

    protected static function booted(): void
    {
        // the forPath()/byStem() lookup is memoised per process: forget it when a photo is added, changed or removed
        static::saved(fn () => self::$byPath = null);
        static::deleted(fn () => self::$byPath = null);
    }

    /** Look up by stem path; one query per request. */
    public static function forPath(?string $path): ?self
    {
        if (! $path) {
            return null;
        }
        self::$byPath ??= static::query()->get()->keyBy('path')->all();

        return self::$byPath[$path] ?? null;
    }

    /** The photo whose stored path starts with "media/{stem}-" (stems are seeded as media/<stem>-<random>); uses the same one-query lookup as forPath(). */
    public static function byStem(string $stem): ?self
    {
        self::$byPath ??= static::query()->get()->keyBy('path')->all();
        $prefix = "media/{$stem}-";
        foreach (self::$byPath as $path => $media) {
            if (str_starts_with($path, $prefix)) {
                return $media;
            }
        }

        return null;
    }

    /** Is the photo still referenced anywhere (including by records in the Trash)? */
    public function isInUse(): bool
    {
        $columns = [['package_images', 'path'], ['packages', 'og_image'], ['packages', 'map_image'], ['destinations', 'image'],
            ['tour_types', 'image'], ['travel_styles', 'image'], ['team_members', 'image'], ['testimonials', 'photo'],
            ['posts', 'image'], ['pages', 'og_image'], ['settings', 'value'], ['quiz_options', 'icon']];
        foreach ($columns as [$table, $column]) {
            if (DB::table($table)->where($column, $this->path)->exists()) {
                return true;
            }
        }
        // JSON columns: slashes are stored escaped, so match on the file name part
        $like = '%'.basename($this->path).'%';

        return DB::table('pages')->where('data', 'like', $like)->exists()
            || DB::table('packages')->where(fn ($w) => $w->where('highlights', 'like', $like)->orWhere('itinerary', 'like', $like)->orWhere('day_highlights', 'like', $like))->exists();
    }

    public function url(?int $width = null): string
    {
        $width ??= max($this->widths);

        // ?v= changes when the image is re-encoded in place (images:import-seed), so visitors never keep a stale cached photo
        return Storage::disk('public')->url("{$this->path}-{$width}.webp").'?v='.($this->updated_at?->timestamp ?? 0);
    }

    public function srcset(): string
    {
        return collect($this->widths)->sort()->map(fn ($w) => $this->url($w)." {$w}w")->implode(', ');
    }
}
