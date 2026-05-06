<?php

test('new users can register', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertCreated()
        ->assertJsonStructure(['message', 'user', 'token', 'token_type']);

    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
    ]);
});
