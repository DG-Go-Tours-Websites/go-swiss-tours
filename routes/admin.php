<?php

use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware(['auth:admin', 'admin.role', \App\Http\Middleware\AdminTransaction::class])->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        // Enquiries
        Route::get('enquiries/export', [Admin\EnquiryController::class, 'export'])->name('enquiries.export');
        Route::resource('enquiries', Admin\EnquiryController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::post('enquiries/{enquiry}/sheet-retry', [Admin\EnquiryController::class, 'retrySheet'])->name('enquiries.sheet-retry');
        Route::post('enquiries/{enquiry}/ghl-retry', [Admin\EnquiryController::class, 'retryGhl'])->name('enquiries.ghl-retry');

        // Packages
        Route::put('packages-order', [Admin\PackageController::class, 'reorder'])->name('packages.reorder');
        Route::post('packages/bulk/{action}', [Admin\PackageController::class, 'bulk'])->whereIn('action', ['trash', 'restore', 'publish', 'unpublish', 'sample', 'unsample', 'feature', 'unfeature'])->name('packages.bulk');
        Route::resource('packages', Admin\PackageController::class)->except('show');
        Route::post('packages/{package}/duplicate', [Admin\PackageController::class, 'duplicate'])->name('packages.duplicate');
        Route::post('packages/{package}/toggle/{field}', [Admin\PackageController::class, 'toggle'])->whereIn('field', ['is_published', 'is_featured'])->name('packages.toggle');

        Route::resource('tour-types', Admin\TourTypeController::class)->except('show')->parameters(['tour-types' => 'tour_type']);
        Route::resource('destinations', Admin\DestinationController::class)->except('show');
        Route::resource('travel-styles', Admin\TravelStyleController::class)->except('show')->parameters(['travel-styles' => 'travel_style']);

        // Quiz
        Route::get('quiz', [Admin\QuizController::class, 'index'])->name('quiz.index');
        Route::post('quiz', [Admin\QuizController::class, 'store'])->name('quiz.store');
        Route::put('quiz/{step}', [Admin\QuizController::class, 'update'])->name('quiz.update');
        Route::delete('quiz/{step}', [Admin\QuizController::class, 'destroy'])->name('quiz.destroy');

        // Pages, testimonials, FAQs, blog
        Route::get('pages', [Admin\PageController::class, 'index'])->name('pages.index');
        Route::get('pages/{page}/edit', [Admin\PageController::class, 'edit'])->name('pages.edit');
        Route::put('pages/{page}', [Admin\PageController::class, 'update'])->name('pages.update');
        Route::resource('testimonials', Admin\TestimonialController::class)->except('show');
        Route::resource('faqs', Admin\FaqController::class)->except('show');
        Route::resource('team', Admin\TeamController::class)->except('show');
        Route::resource('posts', Admin\PostController::class)->except('show');

        // Settings, users, media
        Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::get('gohighlevel', [Admin\GhlController::class, 'edit'])->name('ghl.edit');
        Route::put('gohighlevel', [Admin\GhlController::class, 'update'])->name('ghl.update');
        Route::post('gohighlevel/test', [Admin\GhlController::class, 'test'])->name('ghl.test');
        Route::post('gohighlevel/setup', [Admin\GhlController::class, 'setup'])->name('ghl.setup');
        Route::get('google-sheets', [Admin\SheetsController::class, 'edit'])->name('sheets.edit');
        Route::put('google-sheets', [Admin\SheetsController::class, 'update'])->name('sheets.update');
        Route::post('google-sheets/test', [Admin\SheetsController::class, 'test'])->name('sheets.test');
        Route::get('recaptcha',[Admin\RecaptchaController::class, 'edit'])->name('recaptcha.edit');
        Route::put('recaptcha', [Admin\RecaptchaController::class, 'update'])->name('recaptcha.update');
        Route::post('recaptcha/test', [Admin\RecaptchaController::class, 'test'])->name('recaptcha.test');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
        Route::resource('snippets', Admin\SnippetController::class)->except('show'); // Header & Footer code (administrators only)
        Route::get('maintenance', [Admin\MaintenanceController::class, 'edit'])->name('maintenance.edit');   // maintenance mode on/off (administrators only)
        Route::put('maintenance', [Admin\MaintenanceController::class, 'update'])->name('maintenance.update');
        // History: who changed what and when. Editors may read it; restoring and the Trash are administrators only
        Route::get('history', [Admin\HistoryController::class, 'index'])->name('history.index');
        Route::get('history/{log}', [Admin\HistoryController::class, 'show'])->whereNumber('log')->name('history.show');
        Route::post('history/{log}/restore', [Admin\HistoryController::class, 'restore'])->whereNumber('log')->name('restore.store');
        Route::get('trash', [Admin\TrashController::class, 'index'])->name('trash.index');
        Route::post('trash/passkey-options', [Admin\TrashController::class, 'passkeyOptions'])->name('trash.passkey-options');
        Route::post('trash/{type}/{id}/restore', [Admin\TrashController::class, 'restore'])->whereNumber('id')->name('trash.restore');
        Route::delete('trash/{type}/{id}', [Admin\TrashController::class, 'destroy'])->whereNumber('id')->middleware('throttle:10,1')->name('trash.destroy')
            ->withoutMiddleware(\App\Http\Middleware\AdminTransaction::class); // a wrong password must not roll back the rate limit; the delete has its own transaction
        Route::resource('users', Admin\AdminUserController::class)->except('show');

        // My security (every admin and editor): password, two-factor, passkeys
        Route::get('account/security', [Admin\SecurityController::class, 'edit'])->name('account.security');
        Route::post('account/password', [Admin\SecurityController::class, 'password'])->name('account.password');
        Route::post('account/two-factor/start', [Admin\SecurityController::class, 'twoFactorStart'])->name('account.2fa.start');
        Route::post('account/two-factor/confirm', [Admin\SecurityController::class, 'twoFactorConfirm'])->name('account.2fa.confirm');
        Route::post('account/two-factor/recovery', [Admin\SecurityController::class, 'twoFactorRecovery'])->name('account.2fa.recovery');
        Route::delete('account/two-factor', [Admin\SecurityController::class, 'twoFactorDisable'])->name('account.2fa.disable');
        Route::post('account/passkeys/options', [Admin\SecurityController::class, 'passkeyOptions'])->name('account.passkeys.options');
        Route::post('account/passkeys', [Admin\SecurityController::class, 'passkeyStore'])->name('account.passkeys.store');
        Route::delete('account/passkeys/{passkey}', [Admin\SecurityController::class, 'passkeyDestroy'])->name('account.passkeys.destroy');


        // Login security (administrators only): lock-out rules, custom login address, threat network, blocked IPs
        Route::get('login-security', [Admin\LoginSecurityController::class, 'edit'])->name('login-security.edit');
        Route::put('login-security', [Admin\LoginSecurityController::class, 'update'])->name('login-security.update');
        Route::post('login-security/test-key', [Admin\LoginSecurityController::class, 'testKey'])->name('login-security.test-key');
        Route::delete('login-security/blocked/{blockedIp}', [Admin\LoginSecurityController::class, 'unblock'])->name('login-security.unblock');
        Route::get('media', [Admin\MediaController::class, 'index'])->name('media.index');
        Route::post('media', [Admin\MediaController::class, 'store'])->name('media.store');
        Route::put('media/{media}', [Admin\MediaController::class, 'update'])->name('media.update');
        Route::delete('media/{media}', [Admin\MediaController::class, 'destroy'])->name('media.destroy');
    });

    // Sign-in (last, so it never shadows an admin screen). The address is /admin/{slug}, see App\Support\LoginUrl.
    Route::middleware('guest:admin')->where(['loginSlug' => '[A-Za-z0-9_-]+'])->group(function () {
        Route::get('{loginSlug}', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('{loginSlug}', [Admin\AuthController::class, 'login'])->middleware('throttle:admin-login')->name('login.submit');
        Route::get('{loginSlug}/two-factor', [Admin\AuthController::class, 'showChallenge'])->name('2fa');
        Route::post('{loginSlug}/two-factor', [Admin\AuthController::class, 'challenge'])->middleware('throttle:admin-login')->name('2fa.verify');
        Route::post('{loginSlug}/passkey/options', [Admin\AuthController::class, 'passkeyOptions'])->middleware('throttle:admin-login')->name('passkey.options');
        Route::post('{loginSlug}/passkey', [Admin\AuthController::class, 'passkeyVerify'])->middleware('throttle:admin-login')->name('passkey.verify');
    });
});
