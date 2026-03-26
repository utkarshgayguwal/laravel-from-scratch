<?php

use App\Models\Idea;
use Illuminate\Support\Facades\Route;

//index
Route::get('/ideas', function () {
    $ideas = Idea::all();

    return view('idea.index', [
        'ideas' => $ideas,
    ]);
});

//create
Route::get('/ideas/create', function () {
    return view('idea.create');
});

//show
Route::get('/ideas/{idea}', function (Idea $idea) {
    return view('idea.preview', [
        'idea' => $idea,
    ]);
});

//store
Route::post('/ideas', function () {
    $idea = request()->input('ideas');
    Idea::create([
        'description' => $idea,
        'status'      => 'pending',
    ]);

    return redirect('/ideas');
});

//edit
Route::get('/ideas/{idea}/edit', function (Idea $idea) {
    return view('idea.edit', [
        'idea' => $idea,
    ]);
});

//update
Route::patch('/ideas/{idea}', function (Idea $idea) {
    $idea->update([
        'description' => request('ideas'),
    ]);
    return redirect("ideas/{$idea->id}");
});

//destroy
Route::delete('/ideas/{idea}', function (Idea $idea) {
    $idea->delete();
    return redirect('/ideas');
});
