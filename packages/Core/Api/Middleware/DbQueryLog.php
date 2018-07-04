<?php

    namespace Czone\Core\Api\Middleware;

    use DB;
    use Closure;

    class DbQueryLog
    {
        public function __construct()
        {

        }

        public function handle($request, Closure $next)
        {
            DB::enableQueryLog();
            return $next($request);
        }

        public function terminate($request, $response)
        {
            // Store or dump the log data...
            dd(
                DB::getQueryLog()
            );
        }
    }