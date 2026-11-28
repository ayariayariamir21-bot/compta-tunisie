<?php

use App\Models\User;

test('sends visitors from the home page to the login page', function () {
    $this->get(route('home'))->assertRedirect(route('login'));
});

test('sends signed-in users from the home page to the dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('home'))
        ->assertRedirect(route('dashboard'));
});
