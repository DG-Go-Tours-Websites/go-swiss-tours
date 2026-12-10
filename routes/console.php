<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Admin > Trash: delete for good after 60 days (needs the cron line in docs/reference/DEPLOYMENT.md)
\Illuminate\Support\Facades\Schedule::command('trash:purge')->daily();
