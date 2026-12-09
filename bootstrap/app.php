<?php

use App\Http\Middleware\CaptureTracking;
use App\Http\Middleware\EnsureAdminRole;
use App\Http\Middleware\LoginUrlDefault;
use App\Http\Middleware\MaintenanceMode;
use App\Support\LoginUrl;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [LoginUrlDefault::class, SecurityHeaders::class, MaintenanceMode::class, CaptureTracking::class]);
        // with a custom login address, signed-out visitors to /admin/* get a plain 404 instead of being pointed at it
        $middleware->redirectGuestsTo(fn () => LoginUrl::isCustom() ? throw new NotFoundHttpException() : route('admin.login', ['loginSlug' => LoginUrl::slug()]));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
        $middleware->alias(['admin.role' => EnsureAdminRole::class]);
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
