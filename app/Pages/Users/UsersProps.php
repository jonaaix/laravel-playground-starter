<?php

declare(strict_types=1);

namespace App\Pages\Users;

use App\Pages\Users\Queries\UsersQuery;
use App\Pages\Users\State\UsersPreferences;
use App\Pages\Users\State\UsersViewProfiles;
use Illuminate\Http\Request;

class UsersProps
{
    /**
     * @return array<string, mixed>
     */
    public function build(Request $request): array
    {
        $profiles = UsersViewProfiles::store();
        $userId = $request->user()?->id;
        $ref = $request->string('view')->toString();

        return [
            'dataUrl' => route('admin.users.data'),
            'storeUrl' => route('admin.users.store'),
            'updateUrl' => route('admin.users.update', ['user' => '__ID__']),
            'destroyUrl' => route('admin.users.destroy', ['user' => '__ID__']),
            'preferencesUrl' => route('admin.users.preferences'),
            'profilesUrl' => route('admin.users.profiles.store'),
            'profileUrl' => route('admin.users.profiles.update', ['profile' => '__REF__']),
            'profiles' => $profiles->forUser($userId),
            'activeProfile' => $ref !== '' ? $profiles->shared($ref, $userId) : null,
            'preferences' => UsersPreferences::store()->forUser($userId),
            'perPageOptions' => UsersQuery::PER_PAGE_OPTIONS,
            'initial' => UsersQuery::state($request),
        ];
    }
}
