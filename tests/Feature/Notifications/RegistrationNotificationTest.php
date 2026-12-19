<?php

use App\Models\AppSetting;
use App\Models\User;
use App\Pages\Users\UsersPage;

it('tells every active account about a new registration, but not the new person', function () {
    AppSetting::set('registration_enabled', true);
    $active = User::factory()->create();
    $disabled = User::factory()->disabled()->create();

    $this->post(route('register.store'), [
        'name' => 'New Person',
        'email' => 'new@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $registered = User::query()->where('email', 'new@example.com')->sole();

    expect($active->notifications()->sole()->data)->toMatchArray([
        'title' => 'New user registered',
        'body' => 'New Person · new@example.com',
        'url' => UsersPage::url(['q' => 'new@example.com']),
    ])
        ->and($disabled->notifications()->count())->toBe(0)
        ->and($registered->notifications()->count())->toBe(0);
});
