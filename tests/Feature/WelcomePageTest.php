<?php

use App\Models\AppSetting;

it('links to sign-up only while registration is open', function (bool $isOpen) {
    AppSetting::set('registration_enabled', $isOpen);

    $response = $this->get(route('home'))->assertOk();

    $isOpen
        ? $response->assertSee(route('register'))
        : $response->assertDontSee(route('register'));
})->with(['open' => true, 'closed' => false]);
