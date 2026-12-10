<?php

namespace App\\Http\\Middleware;

use Closure;
use Illuminate\\Http\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class EnsurePlatformInstalled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! is_file(storage_path('app/installed.lock'))
            && ! $request->is('install')
            && ! $request->is('install/*')
            && ! $request->is('up')) {
            return redirect()->route('install.index');
        }

        return $next($request);
    }
}
