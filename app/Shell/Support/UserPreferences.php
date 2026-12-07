<?php

declare(strict_types=1);

namespace App\Shell\Support;

use Illuminate\Database\Eloquent\Model;

class UserPreferences
{
    public const string APPEARANCE = 'appearance';

    public const string SIDEBAR = 'sidebar';

    public const array SIDEBAR_STATES = ['expanded', 'collapsed'];

    /**
     * @return array<string, list<string>>
     */
    public static function options(): array
    {
        return [
            self::APPEARANCE => array_values((array) config('shell.appearances')),
            self::SIDEBAR => self::SIDEBAR_STATES,
        ];
    }

    /**
     * @return array{appearance: string, sidebar: string}
     */
    public static function for(?Model $user): array
    {
        $stored = (array) ($user?->getAttribute('shell_preferences') ?? []);

        return collect(self::options())
            ->map(fn (array $allowed, string $key): string => in_array($stored[$key] ?? null, $allowed, true) ? $stored[$key] : $allowed[0])
            ->all();
    }

    public static function set(Model $user, string $key, string $value): void
    {
        $user->forceFill([
            'shell_preferences' => [...(array) ($user->getAttribute('shell_preferences') ?? []), $key => $value],
        ])->save();
    }
}
