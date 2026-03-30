<?php

use App\Models\User;

test('register a user', function() {
    // Go to /register
    $page = visit('/register');

    // fill the form
    $page->type('name', 'swapnil')
    ->type('email', 'swapnil4@gmail.com')
    ->type('password', 'swapnil_pareek')
    ->press('@register-button')
    ->assertPathIs('/ideas');

    expect(User::where('email', 'swapnil4@gmail.com')->exists())->toBe(true);
    $this->assertAuthenticated();


    // user count should be one
    // user should be sign in or authenticate
    // user should be on /idea
});
