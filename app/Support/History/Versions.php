<?php

namespace App\Support\History;

use App\Models\ActivityLog;
use App\Models\AdminUser;
use App\Models\CodeSnippet;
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
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Full before/after snapshots of admin changes (the History's rollback data). A snapshot is a flat
 * [field => value] array: the columns plus the related rows that belong to the record (gallery, package
 * FAQs, destinations, quiz options...). Secrets are compared in memory but never stored.
 *
 * save() wraps a change and writes ONE history entry for it, in the same database transaction. Writes
 * made outside save() are still snapshotted by the LogsActivity trait (columns only).
 */
class Versions
{
    /** Models that go to the Trash when deleted. */
    public const TRASHABLE = [
        Package::class, TourType::class, Destination::class, TravelStyle::class, Post::class, Testimonial::class,
        Faq::class, TeamMember::class, QuizStep::class, CodeSnippet::class, Media::class,
    ];

    /** Models whose history entries carry snapshots (settings are handled by group). Enquiries never are. */
    public const SNAPSHOT = [...self::TRASHABLE, Page::class, QuizOption::class, AdminUser::class];

    /** Settings screens: group => [label, keys]. One history entry per save of a screen. */
    public const SETTINGS = [
        'site' => ['Site settings', ['brand_name', 'company_name', 'tagline', 'phone', 'phone_display', 'email', 'address',
            'facebook_url', 'instagram_url', 'youtube_url', 'notification_emails', 'gtm_id', 'modal_discount_percent', 'footer_text',
            'google_rating', 'google_reviews_url', 'default_meta_title', 'default_meta_description', 'terms_version',
            'google_rating_enabled', 'logo', 'favicon', 'default_og_image']],
        'maintenance' => ['Maintenance mode', ['maintenance_enabled', 'maintenance_message']],
        'ghl' => ['GoHighLevel', ['ghl_location_id', 'ghl_api_token_enc', 'ghl_enabled']],
        'sheets' => ['Google Sheets', ['sheets_webhook_url_enc', 'sheets_enabled']],
        'recaptcha' => ['reCAPTCHA', ['recaptcha_site_key', 'recaptcha_secret_key', 'recaptcha_secret_key_enc']],
        'login' => ['Login security', ['admin_login_slug', 'login_max_attempts', 'login_lockout_minutes', 'threat_network_enabled',
            'threat_report', 'threat_min_score', 'abuseipdb_key_enc']],
    ];

    private const IGNORE = ['id', 'created_at', 'updated_at', 'deleted_at', 'last_login_at', 'remember_token'];

    /** @var Model[] records currently inside save(): their own model events are not logged separately */
    private static array $stack = [];

    public static function versioned(Model $m): bool
    {
        return in_array($m::class, self::SNAPSHOT, true);
    }

    /** Is this write already part of the entry that save() is about to make? */
    public static function covers(Model $m): bool
    {
        $root = end(self::$stack);
        if (! $root) {
            return false;
        }
        if ($m::class === $root::class) {
            return $root->getKey() === null || $m->getKey() === $root->getKey();
        }

        return ($root instanceof Package && $m instanceof Faq && $m->package_id)
            || ($root instanceof QuizStep && $m instanceof QuizOption);
    }

    /**
     * Runs a change to one record and records it. Nothing is written when nothing changed.
     * $subject is the record that $change creates, edits or deletes.
     */
    public static function save(Model $subject, Closure $change, ?string $action = null, ?ActivityLog $from = null, bool $system = false): mixed
    {
        return DB::transaction(function () use ($subject, $change, $action, $from, $system) {
            $before = $subject->exists ? self::read($subject) : null;
            self::$stack[] = $subject;
            try {
                $result = $change();
            } finally {
                array_pop(self::$stack);
            }
            $after = $subject->exists ? self::read($subject) : null;

            if ($before && $after && $before['trashed'] === $after['trashed']
                && self::same($before['data'], $after['data']) && self::same($before['secrets'], $after['secrets'])) {
                return $result;
            }
            if (! $before && ! $after) {
                return $result;
            }
            $action ??= match (true) {
                ! $before => 'created',
                ! $after => 'deleted',
                $after['trashed'] && ! $before['trashed'] => 'trashed',
                $before['trashed'] && ! $after['trashed'] => 'restored',
                default => 'updated',
            };
            self::write($action, $subject, $before, $after, $from, $system);

            return $result;
        });
    }

    /** Same, for one settings screen. */
    public static function settings(string $group, Closure $change, ?string $action = null, ?ActivityLog $from = null): mixed
    {
        return DB::transaction(function () use ($group, $change, $action, $from) {
            $before = self::readSettings($group);
            self::$stack[] = new Setting;
            try {
                $result = $change();
            } finally {
                array_pop(self::$stack);
            }
            $after = self::readSettings($group);

            if (self::same($before['data'], $after['data']) && self::same($before['secrets'], $after['secrets'])) {
                return $result;
            }
            $label = self::SETTINGS[$group][0];
            $changes = self::changes($before, $after);
            ActivityLog::record($action ?? 'updated', null, $changes, ($action === 'restored' ? 'Restored' : 'Updated').' '.$label
                .' ('.str_replace('_', ' ', implode(', ', array_slice(array_keys($changes), 0, 6))).(count($changes) > 6 ? ', ...' : '').')', null, [
                    'subject_type' => ActivityLog::TYPES[Setting::class], 'subject_class' => Setting::class, 'subject_label' => $group,
                    'before' => $before['data'], 'after' => $after['data'], 'restored_from_id' => $from?->id,
                ]);

            return $result;
        });
    }

    public static function readSettings(string $group): array
    {
        $rows = Setting::query()->whereIn('key', self::SETTINGS[$group][1])->pluck('value', 'key');
        $data = $secrets = [];
        foreach (self::SETTINGS[$group][1] as $key) {
            $value = ($rows[$key] ?? '') === '' ? null : $rows[$key];
            if (preg_match(ActivityLog::SECRET, $key)) {
                $secrets[$key] = $value;
            } else {
                $data[$key] = $value;
            }
        }

        return ['data' => $data, 'secrets' => $secrets, 'trashed' => false];
    }

    /** The record as stored now, or null when its row is gone. */
    public static function read(Model $subject): ?array
    {
        $fresh = $subject->newQueryWithoutScopes()->find($subject->getKey());

        return $fresh ? self::of($fresh) : null;
    }

    /** Snapshot of a loaded model: ['data' => public values, 'secrets' => compare-only values, 'trashed' => bool]. */
    public static function of(Model $m): array
    {
        $data = $secrets = [];
        foreach ($m->getAttributes() as $key => $raw) {
            if (in_array($key, self::IGNORE, true)) {
                continue;
            }
            if (preg_match(ActivityLog::SECRET, $key)) {
                $secrets[$key] = $raw;

                continue;
            }
            $data[$key] = self::plain($m->getAttribute($key));
        }

        return ['data' => $data + self::relations($m), 'secrets' => $secrets, 'trashed' => $m->getAttribute('deleted_at') !== null];
    }

    public static function plain(mixed $value): mixed
    {
        return $value instanceof \DateTimeInterface ? $value->format('Y-m-d H:i:s') : $value;
    }

    private static function relations(Model $m): array
    {
        $id = $m->getKey();
        $ids = fn (string $table, string $where, string $column) => DB::table($table)->where($where, $id)->orderBy($column)->pluck($column)->map(fn ($v) => (int) $v)->all();

        return match (true) {
            $m instanceof Package => [
                'images' => DB::table('package_images')->where('package_id', $id)->orderBy('sort')->orderBy('id')->get(['path', 'alt', 'sort'])
                    ->map(fn ($r) => ['path' => $r->path, 'alt' => $r->alt, 'sort' => (int) $r->sort])->all(),
                'faqs' => DB::table('faqs')->where('package_id', $id)->whereNull('deleted_at')->orderBy('sort')->orderBy('id')->get(['question', 'answer', 'sort', 'is_active'])
                    ->map(fn ($r) => ['question' => $r->question, 'answer' => $r->answer, 'sort' => (int) $r->sort, 'is_active' => (bool) $r->is_active])->all(),
                'featured_destinations' => $ids('destination_package', 'package_id', 'destination_id'),
                'travel_styles' => $ids('package_travel_style', 'package_id', 'travel_style_id'),
            ],
            $m instanceof QuizStep => [
                'options' => DB::table('quiz_options')->where('quiz_step_id', $id)->orderBy('sort')->orderBy('id')->get(['id', 'label', 'icon', 'sort', 'is_active'])
                    ->map(fn ($r) => ['id' => (int) $r->id, 'label' => $r->label, 'icon' => $r->icon, 'sort' => (int) $r->sort, 'is_active' => (bool) $r->is_active])->all(),
            ],
            $m instanceof Destination => ['featured_packages' => $ids('destination_package', 'destination_id', 'package_id')],
            $m instanceof TravelStyle => ['packages' => $ids('package_travel_style', 'travel_style_id', 'package_id')],
            default => [],
        };
    }

    /** Equal for History purposes: key order and null / '' / [] do not matter. */
    public static function same(mixed $a, mixed $b): bool
    {
        return json_encode(self::normalise($a)) === json_encode(self::normalise($b));
    }

    private static function normalise(mixed $v): mixed
    {
        if ($v === null || $v === '' || $v === []) {
            return null;
        }
        if (is_array($v)) {
            if (! array_is_list($v)) {
                ksort($v);
            }

            return array_map(fn ($x) => self::normalise($x), $v);
        }

        return is_bool($v) ? (string) (int) $v : (is_scalar($v) ? (string) $v : $v);
    }

    /** [field => [old, new]] for the History list; secrets only say that they changed. */
    private static function changes(?array $before, ?array $after): array
    {
        $out = [];
        if (! $before || ! $after) {
            return $out;
        }
        foreach (['data', 'secrets'] as $part) {
            foreach (array_keys($before[$part] + $after[$part]) as $field) {
                $old = $before[$part][$field] ?? null;
                $new = $after[$part][$field] ?? null;
                if (! self::same($old, $new)) {
                    $out[$field] = $part === 'secrets' ? ['(hidden)', '(hidden)'] : [$old, $new];
                }
            }
        }

        return $out;
    }

    private static function write(string $action, Model $subject, ?array $before, ?array $after, ?ActivityLog $from, bool $system): void
    {
        ActivityLog::record($action, $subject, in_array($action, ['updated', 'restored'], true) ? self::changes($before, $after) : null, null, null, [
            'subject_class' => $subject::class, 'before' => $before['data'] ?? null, 'after' => $after['data'] ?? null,
            'restored_from_id' => $from?->id,
        ], $system);
    }
}
