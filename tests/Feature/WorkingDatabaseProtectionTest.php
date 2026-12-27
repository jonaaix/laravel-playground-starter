<?php

declare(strict_types=1);

use App\Models\User;
use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Spatie\TemporaryDirectory\TemporaryDirectory;

beforeEach(function (): void {
    $this->temporaryDirectory = (new TemporaryDirectory)->create();
});

afterEach(function (): void {
    unset($_SERVER['DB_CONNECTION'], $_SERVER['DB_DATABASE'], $_SERVER['APP_CONFIG_CACHE']);

    $this->temporaryDirectory->delete();
});

it('stays on the in-memory database when the environment names another one', function (string $connection): void {
    $_SERVER['DB_CONNECTION'] = $connection;
    $_SERVER['DB_DATABASE'] = $this->temporaryDirectory->path('working.sqlite');

    $this->refreshApplication();

    expect(DB::connection()->getDriverName())->toBe('sqlite')
        ->and(DB::connection()->getDatabaseName())->toBe(':memory:');
})->with(['sqlite', 'mariadb']);

it('refuses to run on a cached configuration', function (): void {
    $cachedConfig = $this->temporaryDirectory->path('config.php');
    File::put($cachedConfig, '<?php return '.var_export(config()->all(), true).';');
    $_SERVER['APP_CONFIG_CACHE'] = $cachedConfig;

    expect(fn () => $this->refreshApplication())->toThrow(RuntimeException::class, 'php artisan config:clear');
});

it('blocks commands that delete data outside of tests', function (string $command): void {
    $user = User::factory()->create();
    (new AppServiceProvider(app()))->boot();

    $this->artisan($command, ['--force' => true])->assertFailed();

    $this->assertModelExists($user);
})->with(['migrate:fresh', 'migrate:refresh', 'migrate:reset', 'migrate:rollback', 'db:wipe']);
