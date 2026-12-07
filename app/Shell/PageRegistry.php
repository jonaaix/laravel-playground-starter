<?php

declare(strict_types=1);

namespace App\Shell;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use ReflectionClass;

class PageRegistry
{
    /** @var list<class-string<Page>>|null */
    private ?array $pages = null;

    /**
     * @return list<class-string<Page>>
     */
    public function all(): array
    {
        return $this->pages ??= $this->discover();
    }

    /**
     * @return list<class-string<Page>>
     */
    public function forPanel(Panel $panel): array
    {
        return array_values(array_filter(
            $this->all(),
            fn (string $page): bool => $page::panel() === $panel->id,
        ));
    }

    /**
     * @return list<class-string<Page>>
     */
    public function accessibleIn(Panel $panel, ?Authenticatable $user): array
    {
        return array_values(array_filter(
            $this->forPanel($panel),
            fn (string $page): bool => $this->allows($page, $user),
        ));
    }

    /**
     * @param  class-string<Page>  $page
     */
    public function allows(string $page, ?Authenticatable $user): bool
    {
        if ($user === null) {
            return false;
        }

        return $page::ability() === null || Gate::forUser($user)->allows($page::ability());
    }

    /**
     * @return list<class-string<Page>>
     */
    private function discover(): array
    {
        $pages = [];

        foreach ((array) config('shell.pages', []) as $pattern) {
            foreach (glob(base_path($pattern), GLOB_ONLYDIR) ?: [] as $directory) {
                foreach ([...(glob($directory.'/*Page.php') ?: []), ...(glob($directory.'/*/*Page.php') ?: [])] as $file) {
                    $class = $this->classFromFile($file);

                    if ($class !== null) {
                        $pages[$class] = $class;
                    }
                }
            }
        }

        ksort($pages);

        return array_values($pages);
    }

    /**
     * @return class-string<Page>|null
     */
    private function classFromFile(string $file): ?string
    {
        $relative = Str::after($file, app_path().DIRECTORY_SEPARATOR);
        $class = 'App\\'.str_replace([DIRECTORY_SEPARATOR, '.php'], ['\\', ''], $relative);

        if (! class_exists($class) || ! is_subclass_of($class, Page::class)) {
            return null;
        }

        return new ReflectionClass($class)->isAbstract() ? null : $class;
    }
}
