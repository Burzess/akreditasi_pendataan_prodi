<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPeriode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('periode_id')) {
            return redirect()->route('dashboard')->with('warning', 'Silahkan pilih periode terlebih dahulu.');
        }

        return $next($request);
    }
} 