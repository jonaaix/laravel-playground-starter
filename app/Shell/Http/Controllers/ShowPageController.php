<?php

declare(strict_types=1);

namespace App\Shell\Http\Controllers;

use App\Shell\Events\PageOpened;
use App\Shell\Page;
use App\Shell\Support\Breadcrumbs;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use Inertia\Response;

class ShowPageController extends Controller
{
    public const string PAGE = 'shellPage';

    public function __invoke(Request $request): Response
    {
        /** @var class-string<Page> $page */
        $page = $request->route()->defaults[self::PAGE];

        event(new PageOpened($page, $request->user()));

        Inertia::share('page', [
            'title' => $page::title(),
            'breadcrumbs' => Breadcrumbs::for($page),
        ]);

        return Inertia::render($page::component(), app($page)->props($request));
    }
}
