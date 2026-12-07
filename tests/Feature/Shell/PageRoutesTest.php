<?php

use App\Models\ModuleVisit;
use App\Models\User;
use App\Pages\Account\AccountPage;
use App\Pages\AppSettings\AppSettingsPage;
use App\Pages\Dashboard\DashboardPage;
use App\Pages\Modules\ModulesPage;
use App\Pages\Users\UsersPage;
use Inertia\Testing\AssertableInertia;

it('redirects guests to the sign-in page', function (string $page) {
    $this->get($page::url())->assertRedirect(route('login'));
})->with([DashboardPage::class, ModulesPage::class, UsersPage::class, AppSettingsPage::class, AccountPage::class]);

it('renders the page inside the shell for a signed-in user', function (string $page, string $component) {
    $this->actingAs(User::factory()->create())
        ->get($page::url())
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $inertia) => $inertia
            ->component($component)
            ->where('page.title', $page::title())
            ->where('shell.panel.id', 'admin'));
})->with([
    [DashboardPage::class, 'Pages/Dashboard/Dashboard'],
    [ModulesPage::class, 'Pages/Modules/Modules'],
    [UsersPage::class, 'Pages/Users/Users'],
    [AppSettingsPage::class, 'Pages/AppSettings/AppSettings'],
    [AccountPage::class, 'Pages/Account/Account'],
]);

it('leads back to the catalog from a catalog page', function () {
    $this->actingAs(User::factory()->create())
        ->get(UsersPage::url())
        ->assertInertia(fn (AssertableInertia $inertia) => $inertia->where('page.breadcrumbs', [
            ['label' => 'Modules', 'url' => ModulesPage::url()],
            ['label' => 'Users', 'url' => UsersPage::url()],
        ]));
});

it('returns 403 for a disabled user and offers no navigation', function () {
    $this->actingAs(User::factory()->disabled()->create())
        ->get(UsersPage::url())
        ->assertForbidden()
        ->assertInertia(fn (AssertableInertia $inertia) => $inertia
            ->component('Pages/Errors/Error')
            ->where('status', 403)
            ->where('shell.navigation', []));
});

it('returns 404 inside the shell for an unknown address', function () {
    $this->actingAs(User::factory()->create())
        ->get('/admin/does-not-exist')
        ->assertNotFound()
        ->assertInertia(fn (AssertableInertia $inertia) => $inertia
            ->component('Pages/Errors/Error')
            ->where('status', 404)
            ->where('auth.user.name', fn (string $name) => $name !== ''));
});

it('counts every visit of a catalog page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(UsersPage::url())->assertOk();
    $this->actingAs($user)->get(UsersPage::url())->assertOk();

    expect(ModuleVisit::query()->whereBelongsTo($user)->sole())
        ->module_ref->toBe(UsersPage::routeName())
        ->visit_count->toBe(2);
});

it('does not count pages outside the catalog', function () {
    $this->actingAs(User::factory()->create())->get(DashboardPage::url())->assertOk();

    expect(ModuleVisit::query()->count())->toBe(0);
});

it('forwards the old profile and password reset addresses', function (string $old, string $new) {
    $this->get($old)->assertRedirect($new);
})->with([
    ['/admin/profile', '/admin/account'],
    ['/admin/password-reset/request', '/admin/forgot-password'],
]);
