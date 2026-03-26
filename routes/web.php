<?php

use App\Models\Idea;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $status = request()->input('status');
    $ideas = Idea::query()
        ->when($status, function ($q) use ($status) {
            $q->where('status', $status);
        })->get();

    return view('welcome', [
        'ideas' => $ideas,
    ]);
});

Route::post('/ideas', function () {
    $idea = request()->input('ideas');
    Idea::create([
        'description' => $idea,
        'status' => 'pending',
    ]);

    return redirect('/');
});

Route::get('delete-ideas', function () {
    session()->forget('ideas');

    return redirect('/');
});
