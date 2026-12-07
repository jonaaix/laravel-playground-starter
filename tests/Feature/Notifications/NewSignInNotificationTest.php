<?php

use App\Listeners\NotifyAboutNewSignIn;
use App\Models\User;

it('tells the person about a sign-in from a device it has not seen', function () {
    $user = User::factory()->create();

    $this->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0) Firefox/130.0')
        ->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertCookie(NotifyAboutNewSignIn::cookieName($user));

    expect($user->notifications()->sole()->data)
        ->title->toBe('New sign-in to your account')
        ->body->toContain('Firefox · Windows');
});

it('stays quiet on a device that signed in before', function () {
    $user = User::factory()->create();

    $this->withCookie(NotifyAboutNewSignIn::cookieName($user), '1')
        ->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);

    $this->assertAuthenticatedAs($user);

    expect($user->notifications()->count())->toBe(0);
});

it('stays quiet after a failed sign-in', function () {
    $user = User::factory()->create();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'wrong']);

    expect($user->notifications()->count())->toBe(0);
});
