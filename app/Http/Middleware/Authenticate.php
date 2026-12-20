<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (!$request->expectsJson()) {
            if ($request->is('admin') || $request->is('admin/*')) {
                //redirect to admin login
                return route('admin.login');
            } elseif ($request->is('lab') || $request->is('lab/*')) {
                //redirect to lab login
                return route('lab.login');
            } elseif ($request->is('vendor') || $request->is('vendor/*')) {
                return route('vendor.showlogin');
            } else {
                return route('auth.login');
            }
        }
    }
}
