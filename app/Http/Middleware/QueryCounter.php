<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;

class QueryCounter
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        DB::flushQueryLog();

     

        DB::enableQueryLog();

        $start = microtime(true);

        $response = $next($request); // ← Controller + Blade 実行

        $queries = DB::getQueryLog();

        logger()->info('SQL METRICS', [
            'count' => count($queries),
            'sql_time_ms' => round(array_sum(array_column($queries, 'time')), 2),
            'render_time_ms' => round((microtime(true) - $start) * 1000, 2),
        ]);

        return $response;
    }
}
