<?php

namespace App\Http\Middleware;

use App\Support\LoginUrl;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

/** Makes route('admin.login') point at the custom sign-in address (Admin > Login security). */
class LoginUrlDefault
{
    public function handle(Request $request, Closure $next)
    {
        URL::defaults(['loginSlug' => LoginUrl::slug()]);

        return $next($request);
    }
}
