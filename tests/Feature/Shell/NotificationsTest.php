<?php

use App\Models\User;
use App\Notifications\Channels\FailSafeBroadcastChannel;
use App\Pages\Dashboard\DashboardPage;
use Inertia\Testing\AssertableInertia;
use Tests\Fixtures\Notifications\TestNotification;
use Tests\Fixtures\Notifications\TestPanelNotification;

it('counts unread notifications in the toolbar', function () {
    $user = User::factory()->create();
    $user->notify(new TestNotification(['title' => 'Backup failed']));
    $user->notify(new TestNotification(['title' => 'Import finished']));
    $user->notifications()->latest()->first()->markAsRead();

    $this->actingAs($user)
        ->get(DashboardPage::url())
        ->assertInertia(fn (AssertableInertia $page) => $page->where('shell.notifications.unread', 1));
});

it('lists only the notifications of the signed-in user, with their link', function () {
    $user = User::factory()->create();
    $user->notify(new TestNotification(['title' => 'Backup failed', 'body' => 'Nightly backup', 'url' => '/admin/users', 'icon' => 'o-exclamation-triangle']));
    User::factory()->create()->notify(new TestNotification(['title' => 'Not mine']));

    $this->actingAs($user)
        ->getJson(route('admin.shell.notifications.index'))
        ->assertOk()
        ->assertJsonCount(1, 'data.items')
        ->assertJsonPath('data.unread', 1)
        ->assertJsonPath('data.items.0.title', 'Backup failed')
        ->assertJsonPath('data.items.0.body', 'Nightly backup')
        ->assertJsonPath('data.items.0.url', '/admin/users')
        ->assertJsonPath('data.items.0.read', false);
});

it('drops a link that leaves the application', function () {
    $user = User::factory()->create();
    $user->notify(new TestNotification(['title' => 'Phish', 'url' => 'https://evil.example/login']));
    $user->notify(new TestNotification(['title' => 'Phish', 'url' => '//evil.example/login']));
    $user->notify(new TestNotification(['title' => 'Phish', 'url' => '/\\evil.example/login']));

    $response = $this->actingAs($user)->getJson(route('admin.shell.notifications.index'))->assertOk();

    expect($response->json('data.items.*.url'))->toBe([null, null, null]);
});

it('falls back to the bell for an icon that does not exist', function () {
    $user = User::factory()->create();
    $user->notify(new TestNotification(['title' => 'Odd', 'icon' => '../../etc/passwd']));

    $this->actingAs($user)
        ->getJson(route('admin.shell.notifications.index'))
        ->assertOk()
        ->assertJsonPath('data.items.0.icon', fn (string $icon) => str_contains($icon, '<svg'));
});

it('marks one notification as read', function () {
    $user = User::factory()->create();
    $user->notify(new TestNotification(['title' => 'One']));
    $user->notify(new TestNotification(['title' => 'Two']));

    $this->actingAs($user)
        ->postJson(route('admin.shell.notifications.read', ['notification' => $user->notifications()->first()->id]))
        ->assertOk()
        ->assertJsonPath('data.unread', 1);
});

it('returns 404 when marking a notification of someone else', function () {
    $owner = User::factory()->create();
    $owner->notify(new TestNotification(['title' => 'Private']));

    $this->actingAs(User::factory()->create())
        ->postJson(route('admin.shell.notifications.read', ['notification' => $owner->notifications()->first()->id]))
        ->assertNotFound();

    expect($owner->unreadNotifications()->count())->toBe(1);
});

it('marks all notifications as read', function () {
    $user = User::factory()->create();
    $user->notify(new TestNotification(['title' => 'One']));
    $user->notify(new TestNotification(['title' => 'Two']));

    $this->actingAs($user)
        ->postJson(route('admin.shell.notifications.read-all'))
        ->assertOk()
        ->assertJsonPath('data.unread', 0);
});

it('pushes a notification to the open toolbar only when a broadcaster is configured', function (?string $key, array $channels) {
    config(['broadcasting.default' => 'reverb', 'broadcasting.connections.reverb.key' => $key]);

    expect(new TestPanelNotification()->via(User::factory()->make()))->toBe($channels);
})->with([
    'configured' => ['app-key', ['database', FailSafeBroadcastChannel::class]],
    'not configured' => [null, ['database']],
]);

it('names the channel the toolbar listens on', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(DashboardPage::url())
        ->assertInertia(fn (AssertableInertia $page) => $page->where('shell.notifications.channel', 'App.Models.User.'.$user->id));
});

it('still delivers the notification when the live connection is down', function () {
    config([
        'broadcasting.default' => 'reverb',
        'broadcasting.connections.reverb.key' => 'app-key',
        'broadcasting.connections.reverb.secret' => 'app-secret',
        'broadcasting.connections.reverb.app_id' => 'app-id',
        'broadcasting.connections.reverb.options.host' => '127.0.0.1',
        'broadcasting.connections.reverb.options.port' => 1,
        'broadcasting.connections.reverb.options.scheme' => 'http',
    ]);
    $user = User::factory()->create();

    $user->notify(new TestPanelNotification);

    expect($user->notifications()->sole()->data['title'])->toBe('Test');
});
