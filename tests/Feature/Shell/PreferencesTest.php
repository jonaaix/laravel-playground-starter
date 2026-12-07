<?php

use App\Models\User;
use App\Pages\Dashboard\DashboardPage;
use Inertia\Testing\AssertableInertia;

it('remembers the appearance per user and applies it on the next page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patchJson(route('admin.shell.preferences'), ['key' => 'appearance', 'value' => 'dark'])
        ->assertOk()
        ->assertJsonPath('data.appearance', 'dark');

    $this->actingAs($user)
        ->get(DashboardPage::url())
        ->assertSee('data-appearance="dark"', escape: false)
        ->assertInertia(fn (AssertableInertia $page) => $page->where('shell.preferences.appearance', 'dark'));
});

it('keeps the other preference when one changes', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->patchJson(route('admin.shell.preferences'), ['key' => 'sidebar', 'value' => 'collapsed'])->assertOk();
    $this->actingAs($user)->patchJson(route('admin.shell.preferences'), ['key' => 'appearance', 'value' => 'light'])->assertOk();

    expect($user->refresh()->shell_preferences)->toBe(['sidebar' => 'collapsed', 'appearance' => 'light']);
});

it('rejects a value the preference does not know', function (string $key, string $value) {
    $this->actingAs(User::factory()->create())
        ->patchJson(route('admin.shell.preferences'), ['key' => $key, 'value' => $value])
        ->assertUnprocessable();
})->with([
    ['appearance', 'neon'],
    ['sidebar', 'dark'],
    ['is_disabled', '0'],
]);

it('returns 401 for guests', function () {
    $this->patchJson(route('admin.shell.preferences'), ['key' => 'appearance', 'value' => 'dark'])->assertUnauthorized();
});
