<?php

use App\Models\User;
use App\Pages\Dashboard\DashboardPage;
use App\Pages\Modules\ModulesPage;
use App\Shell\Support\HeroiconMarkup;
use Inertia\Testing\AssertableInertia;

it('shows only the dashboard and the module catalog in the sidebar', function () {
    $this->actingAs(User::factory()->create())
        ->get(DashboardPage::url())
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->has('shell.navigation', 2)
            ->where('shell.navigation.0.url', DashboardPage::url())
            ->where('shell.navigation.1.url', ModulesPage::url())
            ->where('shell.navigation.0.icon', HeroiconMarkup::svg(DashboardPage::icon()))
            ->where('shell.navigation.1.icon', HeroiconMarkup::svg(ModulesPage::icon())));
});
