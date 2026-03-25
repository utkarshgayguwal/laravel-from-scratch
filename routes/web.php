<?php

use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome');
// Route::view('/', 'welcome', [
//     'greetings' => 'Welcome',
//     'name' => request('name')
// ]);
Route::get('/', function () {
    return view('welcome', [
        'greetings' => 'Welcome',
        'name'      => request('name'),
    ]);
});
Route::view('about-us', 'about-us');
Route::view('contact-us', 'contact-us');
