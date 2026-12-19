<?php

use App\Models\AppSetting;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

it('signs in an active user and records the login time', function () {
    $user = User::factory()->create(['last_login_at' => null]);

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect('/admin');

    $this->assertAuthenticatedAs($user);

    expect($user->refresh()->last_login_at)->not->toBeNull();
});

it('rejects a wrong password', function () {
    $user = User::factory()->create();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'wrong'])
        ->assertSessionHasErrors(['email']);

    $this->assertGuest();
});

it('rejects a disabled user', function () {
    $user = User::factory()->disabled()->create();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors(['email']);

    $this->assertGuest();
});

it('asks for a code before signing in a user with two-factor authentication', function () {
    $user = User::factory()->create();
    $user->forceFill([
        'two_factor_secret' => encrypt('JBSWY3DPEHPK3PXP'),
        'two_factor_recovery_codes' => encrypt(json_encode(['recovery-code'])),
        'two_factor_confirmed_at' => now(),
    ])->save();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('two-factor.login'));

    $this->assertGuest();

    $this->post(route('two-factor.login.store'), ['recovery_code' => 'recovery-code'])->assertRedirect('/admin');

    $this->assertAuthenticatedAs($user);
});

it('offers the sign-up link only while registration is open', function (bool $isOpen) {
    AppSetting::set('registration_enabled', $isOpen);

    $this->get(route('login'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Pages/Auth/SignIn')
            ->where('canRegister', $isOpen));
})->with(['open' => true, 'closed' => false]);

it('signs out and returns to the sign-in page', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('logout'))
        ->assertRedirect('/admin/login');

    $this->assertGuest();
});
