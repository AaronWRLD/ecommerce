<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        // For now, let's just return a simple message to prove it works.
        // Later, we will return the actual profile view.
        return "This is the Profile Page";
    }
}
