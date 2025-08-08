<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo($request): ?string
    {
        // Redirect ke route admin.login jika route login tidak ada
        if ($request->expectsJson()) {
            return null;
        }
        if (\Route::has('login')) {
            return route('login');
        }
        if (\Route::has('admin.login')) {
            return route('admin.login');
        }
        return '/';
    }
}
