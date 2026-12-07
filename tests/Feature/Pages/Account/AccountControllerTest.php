<?php

use App\Models\User;
use App\Pages\Account\AccountPage;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia;

function storeSession(User $user, string $id, string $userAgent, ?int $lastActivity = null): void
{
    DB::table('sessions')->insert([
        'id' => $id,
        'user_id' => $user->id,
        'ip_address' => '203.0.113.7',
        'user_agent' => $userAgent,
        'payload' => '',
        'last_activity' => $lastActivity ?? now()->subHour()->getTimestamp(),
    ]);
}

beforeEach(function () {
    config(['session.driver' => 'database']);
});

it('lists the sessions of the signed-in user with device and browser', function () {
    $user = User::factory()->create();
    storeSession($user, 'phone', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 Version/18.0 Mobile/15E148 Safari/604.1');
    storeSession(User::factory()->create(), 'foreign', 'Mozilla/5.0 (Windows NT 10.0) Firefox/130.0');

    $this->actingAs($user)
        ->get(AccountPage::url())
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('sessions', fn ($sessions) => collect($sessions)->contains(fn (array $session): bool => $session['device'] === 'mobile'
                && $session['browser'] === 'Safari'
                && $session['platform'] === 'iPhone'
                && $session['ip'] === '203.0.113.7'))
            ->where('sessions', fn ($sessions) => collect($sessions)->doesntContain('browser', 'Firefox')));
});

it('leaves out sessions that have expired', function () {
    config(['session.lifetime' => 120]);
    $user = User::factory()->create();
    storeSession($user, 'recent', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 Version/18.0 Mobile/15E148 Safari/604.1');
    storeSession($user, 'expired', 'Mozilla/5.0 (Windows NT 10.0) Firefox/130.0', now()->subMinutes(121)->getTimestamp());

    $this->actingAs($user)
        ->get(AccountPage::url())
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('sessions', fn ($sessions) => collect($sessions)->contains('browser', 'Safari'))
            ->where('sessions', fn ($sessions) => collect($sessions)->doesntContain('browser', 'Firefox')));
});

it('signs out the other sessions of the user and nobody else', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    storeSession($user, 'phone', 'Safari');
    storeSession($other, 'foreign', 'Firefox');

    $this->actingAs($user)
        ->from(AccountPage::url())
        ->delete(route('admin.account.sessions.destroy'), ['password' => 'password'])
        ->assertRedirect(AccountPage::url())
        ->assertSessionHas('status', 'other-sessions-signed-out');

    expect(DB::table('sessions')->where('id', 'phone')->exists())->toBeFalse()
        ->and(DB::table('sessions')->where('id', 'foreign')->exists())->toBeTrue();

    $this->assertAuthenticatedAs($user);
});

it('keeps every session when the password is wrong', function () {
    $user = User::factory()->create();
    storeSession($user, 'phone', 'Safari');

    $this->actingAs($user)
        ->delete(route('admin.account.sessions.destroy'), ['password' => 'wrong'])
        ->assertSessionHasErrorsIn('otherSessions', ['password']);

    expect(DB::table('sessions')->where('id', 'phone')->exists())->toBeTrue();
});

it('saves name and email from the profile card', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(AccountPage::url())
        ->put(route('user-profile-information.update'), ['name' => 'Renamed', 'email' => 'renamed@example.com'])
        ->assertRedirect(AccountPage::url());

    expect($user->refresh())->name->toBe('Renamed')->email->toBe('renamed@example.com');
});

it('returns 403 when a disabled account that is still signed in changes its profile', function () {
    $user = User::factory()->disabled()->create(['name' => 'Before']);

    $this->actingAs($user)
        ->putJson(route('user-profile-information.update'), ['name' => 'After', 'email' => $user->email])
        ->assertForbidden();

    expect($user->refresh()->name)->toBe('Before');
});

it('still lets a disabled account sign out', function () {
    $this->actingAs(User::factory()->disabled()->create())
        ->post(route('logout'))
        ->assertRedirect('/admin/login');

    $this->assertGuest();
});
