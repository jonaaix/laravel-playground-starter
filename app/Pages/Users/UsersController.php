<?php

declare(strict_types=1);

namespace App\Pages\Users;

use App\Models\User;
use App\Pages\Users\Presenters\UserRowPresenter;
use App\Pages\Users\Queries\UsersQuery;
use App\Pages\Users\State\UsersPreferences;
use App\Pages\Users\State\UsersViewProfiles;
use App\Pages\Users\Writers\UserWriter;
use CapeUi\Laravel\Datagrid\Concerns\HandlesPreferences;
use CapeUi\Laravel\Datagrid\Concerns\HandlesViewProfiles;
use CapeUi\Laravel\Datagrid\Preferences\PreferenceStore;
use CapeUi\Laravel\Datagrid\ViewProfiles\ViewProfileStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UsersController extends Controller
{
    use HandlesPreferences;
    use HandlesViewProfiles;

    public function __construct(
        private readonly UsersQuery $query,
        private readonly UserWriter $writer,
        private readonly UserRowPresenter $presenter,
    ) {}

    public function data(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->query->data($request)]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules(null));

        $user = $this->writer->create($data);

        return response()->json(['data' => $this->presenter->present($user, $request->user())], 201);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $data = $request->validate($this->rules($user));

        $user = $this->writer->update($user, $data, $request->user());

        return response()->json(['data' => $this->presenter->present($user, $request->user())]);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        if (! $this->writer->delete($user, $request->user())) {
            return response()->json(['message' => 'You cannot delete your own account.'], 422);
        }

        return response()->json(['data' => ['id' => $user->id]]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(?User $user): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => $user ? ['nullable', 'string', Password::defaults()] : ['required', 'string', Password::defaults()],
            'emailVerified' => ['required', 'boolean'],
            'isDisabled' => ['required', 'boolean'],
        ];
    }

    protected function viewProfiles(): ViewProfileStore
    {
        return UsersViewProfiles::store();
    }

    protected function preferences(): PreferenceStore
    {
        return UsersPreferences::store();
    }
}
