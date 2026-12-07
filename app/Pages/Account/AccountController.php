<?php

declare(strict_types=1);

namespace App\Pages\Account;

use App\Pages\Account\Writers\SessionsWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AccountController extends Controller
{
    public function __construct(private readonly SessionsWriter $sessions) {}

    public function destroyOtherSessions(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('otherSessions', [
            'password' => ['required', 'string', 'current_password'],
        ]);

        $this->sessions->signOutOthers($request, $validated['password']);

        return back()->with('status', 'other-sessions-signed-out');
    }
}
