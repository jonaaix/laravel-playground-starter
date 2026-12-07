<?php

use App\Models\AppSetting;
use App\Models\User;

it('renders the registration page while registration is open', function () {
    AppSetting::set('registration_enabled', true);

    $this->get(route('register'))->assertOk();
});

it('returns 404 for the registration page while registration is closed', function () {
    AppSetting::set('registration_enabled', false);

    $this->get(route('register'))->assertNotFound();
});

it('creates the account and signs the person in', function () {
    AppSetting::set('registration_enabled', true);

    $this->post(route('register.store'), [
        'name' => 'New Person',
        'email' => 'new@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/admin');

    $this->assertAuthenticatedAs(User::query()->where('email', 'new@example.com')->sole());
});

it('refuses a submission once registration was closed after the form opened', function () {
    AppSetting::set('registration_enabled', false);

    $this->post(route('register.store'), [
        'name' => 'Late Person',
        'email' => 'late@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertNotFound();

    expect(User::query()->where('email', 'late@example.com')->exists())->toBeFalse();
});
