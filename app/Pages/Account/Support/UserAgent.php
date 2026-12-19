<?php

declare(strict_types=1);

namespace App\Pages\Account\Support;

final readonly class UserAgent
{
    private const array BROWSERS = [
        'Edge' => '/Edg(e|A|iOS)?\//',
        'Opera' => '/OPR\/|Opera/',
        'Firefox' => '/Firefox\/|FxiOS\//',
        'Chrome' => '/Chrome\/|CriOS\//',
        'Safari' => '/Safari\//',
    ];

    private const array PLATFORMS = [
        'iPhone' => '/iPhone/',
        'iPad' => '/iPad/',
        'Android' => '/Android/',
        'Windows' => '/Windows/',
        'macOS' => '/Macintosh|Mac OS X/',
        'Linux' => '/Linux/',
    ];

    private const array MOBILE_PLATFORMS = ['iPhone', 'iPad', 'Android'];

    public function __construct(
        public string $browser,
        public string $platform,
        public string $device,
    ) {}

    public static function parse(string $userAgent): self
    {
        $browser = self::firstMatch(self::BROWSERS, $userAgent);
        $platform = self::firstMatch(self::PLATFORMS, $userAgent);

        return new self($browser, $platform, in_array($platform, self::MOBILE_PLATFORMS, true) ? 'mobile' : 'desktop');
    }

    /**
     * @param  array<string, string>  $patterns
     */
    private static function firstMatch(array $patterns, string $userAgent): string
    {
        foreach ($patterns as $name => $pattern) {
            if (preg_match($pattern, $userAgent) === 1) {
                return $name;
            }
        }

        return '';
    }
}
