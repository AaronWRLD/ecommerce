<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     */
    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * 1. Tell Laravel to use 'Email_Address' instead of 'email' for database lookups.
     */
    public function username()
    {
        return 'Email_Address';
    }

    /**
     * 2. Update the validation to recognize 'Email_Address' from the form.
     * This prevents the "The email field is required" error from showing up
     * when the user actually filled in 'Email_Address'.
     */
    protected function validateLogin(Request $request)
    {
        $request->validate([
            $this->username() => 'required|string',
            'password' => 'required|string',
        ]);
    }
}
