<?php

namespace App\Concerns;

use App\Models\ActivityLog;
use App\Support\History\Versions;

/** Adds the model's changes made in the admin to Admin > History. Models can list noisy fields in $activityIgnore. */
trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(fn ($m) => $m->logActivity('created'));
        static::updated(fn ($m) => $m->logActivity('updated'));
        static::deleted(fn ($m) => $m->logActivity(method_exists($m, 'isForceDeleting') && ! $m->isForceDeleting() ? 'trashed' : 'deleted'));
        static::registerModelEvent('restored', fn ($m) => $m->logActivity('restored'));
    }

    public function logActivity(string $action): void
    {
        if (Versions::covers($this)) {
            return; // Versions::save() writes one entry for the whole change
        }
        $changes = ActivityLog::diff($this, $action);
        foreach ($this->activityIgnore ?? [] as $field) {
            unset($changes[$field]);
        }
        if (! Versions::versioned($this) || ! auth('admin')->check()) {
            ActivityLog::record($action, $this, $action === 'updated' ? $changes : null);

            return;
        }

        $changes = array_diff_key($changes, array_flip(['updated_at', 'created_at', 'deleted_at']));
        if ($action === 'updated' && ! $changes) {
            return;
        }
        // a hard-deleted row is gone: snapshot what is in memory; otherwise read the stored row
        $now = (Versions::read($this) ?? Versions::of($this))['data'];
        $before = in_array($action, ['trashed', 'deleted'], true) ? $now : null;
        if ($action === 'updated') {
            $before = $now;
            foreach (array_keys($changes) as $field) {
                if (array_key_exists($field, $now)) {
                    $before[$field] = Versions::plain($this->getOriginal($field));
                }
            }
        }
        ActivityLog::record($action, $this, $action === 'updated' ? $changes : null, null, null, [
            'subject_class' => static::class, 'before' => $before, 'after' => $action === 'deleted' ? null : $now,
        ]);
    }
}
