<?php

declare(strict_types=1);

namespace App\Shell\Http\Controllers;

use App\Shell\Support\HeroiconMarkup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Routing\Controller;

class NotificationsController extends Controller
{
    public const int LIMIT = 20;

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json(['data' => [
            'unread' => $user->unreadNotifications()->count(),
            'items' => $user->notifications()
                ->limit(self::LIMIT)
                ->get()
                ->map(fn (DatabaseNotification $notification): array => $this->present($notification))
                ->all(),
        ]]);
    }

    public function read(Request $request, string $notification): JsonResponse
    {
        $request->user()->notifications()->findOrFail($notification)->markAsRead();

        return $this->unread($request);
    }

    public function readAll(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return $this->unread($request);
    }

    private function unread(Request $request): JsonResponse
    {
        return response()->json(['data' => ['unread' => $request->user()->unreadNotifications()->count()]]);
    }

    /**
     * @return array{id: string, title: string, body: ?string, url: ?string, icon: string, read: bool, createdAt: ?string}
     */
    private function present(DatabaseNotification $notification): array
    {
        $data = (array) $notification->data;
        $url = $data['url'] ?? null;

        return [
            'id' => (string) $notification->id,
            'title' => (string) ($data['title'] ?? ''),
            'body' => isset($data['body']) ? (string) $data['body'] : null,
            'url' => is_string($url) && $this->isLocal($url) ? $url : null,
            'icon' => HeroiconMarkup::svg(is_string($data['icon'] ?? null) ? $data['icon'] : null) ?: HeroiconMarkup::svg('o-bell'),
            'read' => $notification->read_at !== null,
            'createdAt' => $notification->created_at?->toIso8601String(),
        ];
    }

    private function isLocal(string $url): bool
    {
        if (str_contains($url, '\\')) {
            return false;
        }

        return (str_starts_with($url, '/') && ! str_starts_with($url, '//')) || str_starts_with($url, rtrim((string) config('app.url'), '/').'/');
    }
}
