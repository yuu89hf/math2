<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class Math2Controller extends Controller
{
    public function index()
    {
        $isGuest = ! Auth::check();
        $user = Auth::user();

        return view('math2', compact('isGuest', 'user'));
    }
}
