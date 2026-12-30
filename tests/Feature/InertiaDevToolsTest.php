<?php

declare(strict_types=1);

use Inertia\DevTools\DevTools;

it('keeps the Inertia DevTools off in the local environment', function () {
    app()->detectEnvironment(fn (): string => 'local');

    expect(DevTools::enabled())->toBeFalse();
});
