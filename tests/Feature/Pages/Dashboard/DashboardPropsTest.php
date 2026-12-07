<?php

use App\Models\User;
use App\Pages\Dashboard\DashboardPage;
use Inertia\Testing\AssertableInertia;

it('greets the signed-in user by name', function () {
    $this->actingAs(User::factory()->create(['name' => 'Ada Lovelace']))
        ->get(DashboardPage::url())
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page->where('userName', 'Ada Lovelace'));
});
