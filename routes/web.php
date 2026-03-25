<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::view('about-us', 'about-us');
Route::view('contact-us', 'contact-us');
