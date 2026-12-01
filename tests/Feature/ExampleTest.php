<?php

test('the application redirects root to home and renders home content', function () {
    $response = $this->get('/');

    $response->assertRedirect('/home');

    $homeResponse = $this->get('/home');

    $homeResponse->assertStatus(200)
        ->assertViewIs('home.index')
        ->assertSee('Must-See Places in Subic')
        ->assertSee('WELCOME TO');
});
