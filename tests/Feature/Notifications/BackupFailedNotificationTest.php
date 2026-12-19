<?php

use Aaix\LaravelEasyBackups\Events\BackupFailed;
use App\Models\User;

it('tells every active account when a backup fails, without repeating the error text', function () {
    $active = User::factory()->create();
    $disabled = User::factory()->disabled()->create();

    BackupFailed::dispatch([], new RuntimeException('mysqldump --password=secret failed'));

    expect($active->notifications()->sole()->data)->toMatchArray(['title' => 'Backup failed', 'body' => 'Details are in the log.'])
        ->and($disabled->notifications()->count())->toBe(0);
});
