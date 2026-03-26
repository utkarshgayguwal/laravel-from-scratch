<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

Route::get('/', function(){
    $ideas = session()->get('ideas', []);
    return view('welcome', [
        'ideas' => $ideas
    ]);
});

Route::post('/ideas', function(){
    $ideas = request()->input('ideas');
    session()->push('ideas', $ideas);
    return redirect('/');
});

Route::get('delete-ideas', function(){
    session()->forget('ideas');
    return redirect('/');
});

