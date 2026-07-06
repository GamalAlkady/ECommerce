<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Route;

class User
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
//        dd(auth()->check());
        if(!auth()->check()){
//        if(empty(session('user'))){
            $request->session()->put('previousRoute', Route::currentRouteName());
            return redirect()->route('login.form');
        }
        else{
            return $next($request);
        }
    }
}
