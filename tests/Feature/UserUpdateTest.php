<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('updates a user successfully via API', function () {
    $user = User::factory()->create();

    $payload = [
        'name' => 'Updated Name',
        'email' => 'updated@example.com',
        'password' => 'NewPassw0rd',
        'birthday' => '1995-05-10',
        'avater_path' => 'https://example.com/avatar.png',
        'phone' => '0991234567',
    ];

    $response = $this->putJson("/api/users/{$user->id}", $payload);

    $response->assertStatus(200);

    // The controller returns the number of affected rows (1 on success)
    expect($response->getContent())->toBe('1');

    // Ensure database reflects the changes
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Updated Name',
        'email' => 'updated@example.com',
        'birthday' => '1995-05-10',
        'avater_path' => 'https://example.com/avatar.png',
        // Note: Controller uses query builder update, so password is stored as provided
        'password' => 'NewPassw0rd',
    ]);
});

it('fails to update when email is already taken by another user', function () {
    $user = User::factory()->create();
    $other = User::factory()->create(['email' => 'taken@example.com']);

    $payload = [
        'name' => 'Someone Else',
        'email' => 'taken@example.com', // already used by $other
        'password' => 'AnotherPass1',
        'birthday' => '1990-01-01',
        'avater_path' => 'https://example.com/another.png',
        'phone' => '0997654321',
    ];

    $response = $this->putJson("/api/users/{$user->id}", $payload);

    $response->assertStatus(422);

    // Ensure original user was not updated to the taken email
    $this->assertDatabaseMissing('users', [
        'id' => $user->id,
        'email' => 'taken@example.com',
    ]);
});


