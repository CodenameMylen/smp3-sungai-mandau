<?php

namespace App\Providers;

use App\Models\Jurusan;
use App\Models\News;
use App\Models\SchoolClass;
use App\Policies\JurusanPolicy;
use App\Policies\NewsPolicy;
use App\Policies\SchoolClassPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Jurusan::class, JurusanPolicy::class);
        Gate::policy(News::class, NewsPolicy::class);
        Gate::policy(SchoolClass::class, SchoolClassPolicy::class);

        Password::defaults(function () {
            $rule = Password::min(12)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols();

            return app()->isProduction() ? $rule->uncompromised(3) : $rule;
        });

        RateLimiter::for('login', function (Request $request) {
            $nomorInduk = Str::upper((string) $request->input('nomor_induk'));

            return Limit::perMinute(6)->by($nomorInduk.'|'.$request->ip());
        });

        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('password-reset', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('sensitive', function (Request $request) {
            $identity = (string) ($request->user()?->id ?? $request->ip());

            return Limit::perMinute(120)->by($identity);
        });

        RateLimiter::for('webhook', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });
    }
}
