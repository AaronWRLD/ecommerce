<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle($request, \Closure $next)
    {
        // 1. Check if the user is logged in
        if (auth()->check()) {

            // 2. Check if their database email matches your .env admin email
            if (auth()->user()->Email_Address === env('ADMIN_EMAIL')) {
                return $next($request); // Let them into the dashboard!
            }
        }

        // 3. If they aren't the admin, kick them back to the home page
        return redirect('/home')->with('error', 'Access Denied. You are not an admin.');
    }
}
