<?php

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('the application returns a response', function () {
    visit('/')->assertSee('Laravel')->debug();
});



// test('the application checks whether the word is present in home page', function () {
//     $page = visit('/');

//     try {
//         $page->assertSee('Laravel');
//     } catch (\Throwable $e) {
//         $page->screenshot(true);
//         throw $e; // keep test failing
//     }
// });

