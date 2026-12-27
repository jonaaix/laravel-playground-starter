<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication(): Application
    {
        $app = parent::createApplication();

        $this->ensureConfigurationIsNotCached($app);
        $this->useInMemoryDatabase($app);

        return $app;
    }

    private function ensureConfigurationIsNotCached(Application $app): void
    {
        if (is_file($app->getCachedConfigPath())) {
            throw new RuntimeException(
                'Tests stopped: the cached configuration points to the working environment. Run "php artisan config:clear" and try again.',
            );
        }
    }

    private function useInMemoryDatabase(Application $app): void
    {
        $app->make('config')->set([
            'database.default' => 'sqlite',
            'database.connections.sqlite.url' => null,
            'database.connections.sqlite.database' => ':memory:',
        ]);

        $app->make('db')->purge('sqlite');

        DB::prohibitDestructiveCommands(false);
    }
}
