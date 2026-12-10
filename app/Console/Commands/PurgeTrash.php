<?php

namespace App\Console\Commands;

use App\Http\Controllers\Admin\TrashController;
use App\Support\History\Restorer;
use App\Support\History\Versions;
use Illuminate\Console\Command;

/** Permanently deletes what has been in the Trash longer than 60 days (scheduled daily). */
class PurgeTrash extends Command
{
    protected $signature = 'trash:purge';

    protected $description = 'Permanently delete items that have been in the Trash for more than 60 days';

    public function handle(): int
    {
        $before = now()->subDays(TrashController::DAYS);
        // packages first: they can be what keeps a tour type, destination or photo in use
        foreach (Versions::TRASHABLE as $class) {
            foreach ($class::onlyTrashed()->where('deleted_at', '<', $before)->get() as $record) {
                $name = class_basename($class).' #'.$record->getKey();
                $why = Restorer::purge($record, system: true);
                $this->line($why ? "Kept {$name}: {$why}" : "Deleted {$name}");
            }
        }

        return self::SUCCESS;
    }
}
