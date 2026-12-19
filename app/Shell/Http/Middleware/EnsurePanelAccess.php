<?php

declare(strict_types=1);

namespace App\Shell\Http\Middleware;

use App\Shell\PanelRegistry;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class EnsurePanelAccess
{
    public function __construct(private readonly PanelRegistry $panels) {}

    public function handle(Request $request, Closure $next, string $panelId): Response
    {
        $panel = $this->panels->get($panelId);

        $request->attributes->set(PanelRegistry::REQUEST_ATTRIBUTE, $panel);

        Gate::authorize($panel->ability);

        return $next($request);
    }
}
