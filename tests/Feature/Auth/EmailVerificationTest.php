<?php

use App\Models\User;

test('email verification screen route is disabled', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/verify-email');

    $response->assertNotFound();
});

test('email verification callback route is disabled', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get("/verify-email/{$user->id}/invalid-hash");

    $response->assertNotFound();
});
