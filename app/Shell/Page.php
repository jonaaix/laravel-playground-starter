<?php

declare(strict_types=1);

namespace App\Shell;

use BackedEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use ReflectionClass;

abstract class Page
{
    abstract public static function title(): string;

    abstract public static function icon(): string;

    /**
     * @return array<string, mixed>
     */
    abstract public function props(Request $request): array;

    public static function panel(): string
    {
        return (string) config('shell.default_panel');
    }

    public static function name(): string
    {
        return Str::kebab(Str::beforeLast(class_basename(static::class), 'Page'));
    }

    public static function slug(): string
    {
        return static::name();
    }

    public static function component(): string
    {
        return Str::of((string) new ReflectionClass(static::class)->getFileName())
            ->after(app_path().DIRECTORY_SEPARATOR)
            ->beforeLast('Page.php')
            ->replace(DIRECTORY_SEPARATOR, '/')
            ->toString();
    }

    public static function group(): ?BackedEnum
    {
        return null;
    }

    public static function navigationSort(): ?int
    {
        return null;
    }

    public static function ability(): ?string
    {
        return null;
    }

    /**
     * @return class-string<Page>|null
     */
    public static function parent(): ?string
    {
        return null;
    }

    public static function routeName(): string
    {
        return static::panel().'.'.static::name();
    }

    /**
     * @param  array<string, mixed>  $parameters
     */
    public static function url(array $parameters = []): string
    {
        return route(static::routeName(), $parameters);
    }

    public static function routesFile(): ?string
    {
        $file = dirname((string) new ReflectionClass(static::class)->getFileName()).'/routes.php';

        return is_file($file) ? $file : null;
    }
}
