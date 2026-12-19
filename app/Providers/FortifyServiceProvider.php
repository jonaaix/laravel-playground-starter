<?php

declare(strict_types=1);

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Support\Timebox;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    private const int SIGN_IN_MICROSECONDS = 200_000;

    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        Fortify::authenticateUsing(fn (Request $request): ?User => app(Timebox::class)->call(function () use ($request): ?User {
            $user = User::query()->where(Fortify::username(), $request->input(Fortify::username()))->first();

            return $user !== null && ! $user->is_disabled && Hash::check((string) $request->input('password'), $user->password) ? $user : null;
        }, self::SIGN_IN_MICROSECONDS));

        $this->registerViews();
        $this->registerRateLimiters();
    }

    public static function registrationIsOpen(): bool
    {
        return (bool) AppSetting::get('registration_enabled', true);
    }

    private function registerViews(): void
    {
        Fortify::loginView(fn (Request $request): Response => Inertia::render('Pages/Auth/SignIn', [
            'canRegister' => self::registrationIsOpen(),
            'urls' => [
                'login' => route('login.store'),
                'register' => route('register'),
                'forgotPassword' => route('password.request'),
            ],
            'status' => $request->session()->get('status'),
        ]));

        Fortify::registerView(function (): Response {
            abort_unless(self::registrationIsOpen(), 404);

            return Inertia::render('Pages/Auth/Register', [
                'urls' => ['register' => route('register.store'), 'login' => route('login')],
            ]);
        });

        Fortify::requestPasswordResetLinkView(fn (Request $request): Response => Inertia::render('Pages/Auth/ForgotPassword', [
            'urls' => ['email' => route('password.email'), 'login' => route('login')],
            'status' => $request->session()->get('status'),
        ]));

        Fortify::resetPasswordView(fn (Request $request): Response => Inertia::render('Pages/Auth/ResetPassword', [
            'token' => (string) $request->route('token'),
            'email' => $request->string('email')->toString(),
            'urls' => ['update' => route('password.update')],
        ]));

        Fortify::twoFactorChallengeView(fn (): Response => Inertia::render('Pages/Auth/TwoFactorChallenge', [
            'urls' => ['challenge' => route('two-factor.login.store'), 'login' => route('login')],
        ]));

        Fortify::confirmPasswordView(fn (): Response => Inertia::render('Pages/Auth/ConfirmPassword', [
            'urls' => ['confirm' => route('password.confirm.store')],
        ]));
    }

    private function registerRateLimiters(): void
    {
        RateLimiter::for('login', function (Request $request): Limit {
            $throttleKey = Str::transliterate(Str::lower((string) $request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', fn (Request $request): Limit => Limit::perMinute(5)->by($request->session()->get('login.id')));
    }
}
