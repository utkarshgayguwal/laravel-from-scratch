<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Auth::login(User::where('name', 'like', 'Tina Homenick')->first());
    if (Auth::check()) {
        Log::info('User logged In');
        Auth::logout();

        return redirect('/');
    } else {
        Log::info('User Logged Out');
    }
    return view('welcome', [
        'tasks' => [
            'Open Laptop',
            'Do Work',
            'Eat',
            'Work More',
            'Travel',
            'Sleep',
        ]
    ]);
});
Route::view('about-us', 'about-us');
Route::view('contact-us', 'contact-us');
