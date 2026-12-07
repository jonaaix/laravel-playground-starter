<?php

declare(strict_types=1);

namespace App\Pages\AppSettings;

use App\Pages\AppSettings\Queries\AppSettingsQuery;
use App\Pages\AppSettings\Writers\AppSettingsWriter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AppSettingsController extends Controller
{
    public function __construct(
        private readonly AppSettingsQuery $query,
        private readonly AppSettingsWriter $writer,
    ) {}

    public function update(Request $request): JsonResponse
    {
        $settings = $request->validate([
            'registrationEnabled' => ['required', 'boolean'],
        ]);

        $this->writer->save($settings);

        return response()->json(['data' => $this->query->settings()]);
    }
}
