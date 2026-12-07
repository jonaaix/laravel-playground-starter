<?php

use Aaix\LaravelEasyBackups\Events\BackupFailed;
use App\Models\User;

it('tells every active account when a backup fails', function () {
    $active = User::factory()->create();
    $disabled = User::factory()->disabled()->create();

    BackupFailed::dispatch([], new RuntimeException('Disk full'));

    expect($active->notifications()->sole()->data)->toMatchArray(['title' => 'Backup failed', 'body' => 'Disk full'])
        ->and($disabled->notifications()->count())->toBe(0);
});
