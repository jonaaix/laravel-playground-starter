<?php

declare(strict_types=1);

namespace App\Shell\Http\Controllers;

use App\Shell\Support\UserPreferences;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;

class PreferencesController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $options = UserPreferences::options();

        $key = $request->validate(['key' => ['required', 'string', Rule::in(array_keys($options))]])['key'];
        $value = $request->validate(['value' => ['required', 'string', Rule::in($options[$key])]])['value'];

        UserPreferences::set($request->user(), $key, $value);

        return response()->json(['data' => UserPreferences::for($request->user())]);
    }
}
