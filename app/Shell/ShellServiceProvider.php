<?php

declare(strict_types=1);

namespace App\Shell;

use Aaix\LaravelIslandsSearch\IslandsSearch;
use App\Shell\Http\Controllers\NotificationsController;
use App\Shell\Http\Controllers\PreferencesController;
use App\Shell\Http\Controllers\ShowPageController;
use App\Shell\Http\Middleware\EnsurePanelAccess;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Inertia\ExceptionResponse;
use Inertia\Inertia;

class ShellServiceProvider extends ServiceProvider
{
    private const array ERROR_STATUSES = [403, 404, 419, 429, 500, 503];

    public function register(): void
    {
        $this->app->singleton(PanelRegistry::class);
        $this->app->singleton(PageRegistry::class);
    }

    public function boot(PanelRegistry $panels, PageRegistry $pages): void
    {
        foreach ($panels->all() as $panel) {
            $this->registerPanelRoutes($panel, $pages);
        }

        $this->renderErrorsInShell();
    }

    private function registerPanelRoutes(Panel $panel, PageRegistry $pages): void
    {
        Route::middleware(['web', 'auth', EnsurePanelAccess::class.':'.$panel->id])
            ->prefix($panel->path)
            ->name($panel->id.'.')
            ->group(function () use ($panel, $pages): void {
                foreach ($pages->forPanel($panel) as $page) {
                    $this->registerPageRoutes($page);
                }

                $this->registerShellRoutes($panel);

                Route::fallback(fn () => abort(404))->name('not-found');
            });
    }

    /**
     * @param  class-string<Page>  $page
     */
    private function registerPageRoutes(string $page): void
    {
        $abilities = $page::ability() === null ? [] : ['can:'.$page::ability()];

        Route::get($page::slug(), ShowPageController::class)
            ->middleware($abilities)
            ->defaults(ShowPageController::PAGE, $page)
            ->name($page::name());

        if ($page::routesFile() !== null) {
            Route::middleware($abilities)
                ->prefix($page::slug())
                ->name($page::name().'.')
                ->group($page::routesFile());
        }
    }

    private function registerShellRoutes(Panel $panel): void
    {
        Route::prefix('shell')->name('shell.')->group(function () use ($panel): void {
            IslandsSearch::route('search', $panel->searchSources)->name('search');

            Route::patch('preferences', PreferencesController::class)->name('preferences');
            Route::get('notifications', [NotificationsController::class, 'index'])->name('notifications.index');
            Route::post('notifications/read-all', [NotificationsController::class, 'readAll'])->name('notifications.read-all');
            Route::post('notifications/{notification}/read', [NotificationsController::class, 'read'])->name('notifications.read');
        });
    }

    private function renderErrorsInShell(): void
    {
        Inertia::handleExceptionsUsing(function (ExceptionResponse $response): mixed {
            if ($response->request->expectsJson() || ! in_array($response->statusCode(), self::ERROR_STATUSES, true)) {
                return null;
            }

            if ($response->statusCode() === 500 && config('app.debug')) {
                return null;
            }

            if ($response->statusCode() === 419) {
                return back()->with('error', 'The page expired. Please try again.');
            }

            return $response
                ->render((string) config('shell.error_component'), ['status' => $response->statusCode()])
                ->withSharedData();
        });
    }
}
