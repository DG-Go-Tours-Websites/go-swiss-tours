<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Every admin change and its History entry are saved together, or not at all. */
class AdminTransaction
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethodSafe()) {
            return $next($request);
        }

        DB::beginTransaction();
        try {
            $response = $next($request);
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
        // errors inside the pipeline arrive here already turned into a response
        isset($response->exception) && $response->exception ? DB::rollBack() : DB::commit();

        return $response;
    }
}
