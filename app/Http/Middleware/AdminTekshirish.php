<?php

namespace App\Http\Middleware;

use Closure;

class AdminTekshirish
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
   public function handle($request, Closure $next)
{
    if (auth()->check() && strtolower(auth()->user()->rol) === 'admin') {
        return $next($request);
    }

    return redirect('/home')->with('error', 'Siz admin emassiz!');
}
}