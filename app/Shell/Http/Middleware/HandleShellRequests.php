<?php

declare(strict_types=1);

namespace App\Shell\Http\Middleware;

use App\Shell\PageRegistry;
use App\Shell\Panel;
use App\Shell\PanelRegistry;
use App\Shell\Support\HeroiconMarkup;
use App\Shell\Support\UserPreferences;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Middleware;

class HandleShellRequests extends Middleware
{
    protected $rootView = 'app';

    public function __construct(
        private readonly PanelRegistry $panels,
        private readonly PageRegistry $pages,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'app' => ['name' => config('app.name')],
            'locale' => app()->getLocale(),
            'csrfToken' => fn (): string => csrf_token(),
            'translations' => fn (): array => $this->translations(),
            'auth' => fn (): array => ['user' => $this->user($request->user())],
            'flash' => fn (): array => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
                'status' => $request->session()->get('status'),
            ],
            'shell' => fn (): ?array => $request->user() === null ? null : $this->shell($request, $request->user()),
        ];
    }

    /**
     * @return array{id: int|string, name: string, email: string, initials: string}|null
     */
    private function user(?Authenticatable $user): ?array
    {
        if ($user === null) {
            return null;
        }

        return [
            'id' => $user->getAuthIdentifier(),
            'name' => (string) $user->name,
            'email' => (string) $user->email,
            'initials' => (string) $user->initials(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function shell(Request $request, Authenticatable $user): array
    {
        $panel = $this->panels->current($request);
        $hasAccess = Gate::forUser($user)->allows($panel->ability);

        return [
            'panel' => [
                'id' => $panel->id,
                'label' => $panel->label,
                'primary' => $panel->primary,
                'homeUrl' => url($panel->path),
            ],
            'navigation' => $hasAccess ? $this->navigation($panel, $user) : [],
            'searchUrl' => $hasAccess ? $panel->route('shell.search') : null,
            'notifications' => $hasAccess ? [
                'unread' => $user->unreadNotifications()->count(),
                'channel' => $this->notificationChannel($user),
                'indexUrl' => $panel->route('shell.notifications.index'),
                'readUrl' => $panel->route('shell.notifications.read', ['notification' => '__ID__']),
                'readAllUrl' => $panel->route('shell.notifications.read-all'),
            ] : null,
            'preferences' => UserPreferences::for($user),
            'preferencesUrl' => $panel->route('shell.preferences'),
            'accountUrl' => $hasAccess ? route($panel->accountRoute) : null,
            'logoutUrl' => route($panel->logoutRoute),
        ];
    }

    private function notificationChannel(Authenticatable $user): string
    {
        return method_exists($user, 'receivesBroadcastNotificationsOn')
            ? (string) $user->receivesBroadcastNotificationsOn()
            : str_replace('\\', '.', $user::class).'.'.$user->getAuthIdentifier();
    }

    /**
     * @return list<array{label: string, url: string, icon: string}>
     */
    private function navigation(Panel $panel, Authenticatable $user): array
    {
        return collect($this->pages->accessibleIn($panel, $user))
            ->filter(fn (string $page): bool => $page::navigationSort() !== null)
            ->sortBy(fn (string $page): int => $page::navigationSort())
            ->map(fn (string $page): array => [
                'label' => $page::title(),
                'url' => $page::url(),
                'icon' => HeroiconMarkup::svg($page::icon()),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<string, string>
     */
    private function translations(): array
    {
        $file = lang_path(app()->getLocale().'.json');

        return is_file($file) ? (array) json_decode((string) file_get_contents($file), true) : [];
    }
}
