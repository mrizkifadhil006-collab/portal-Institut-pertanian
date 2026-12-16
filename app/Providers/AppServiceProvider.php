<?php

namespace App\Providers;

use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\NewsPost;
use App\Models\User;
use App\Policies\AchievementPolicy;
use App\Policies\AnnouncementPolicy;
use App\Policies\NewsPostPolicy;
use App\Policies\UserPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(NewsPost::class, NewsPostPolicy::class);
        Gate::policy(Achievement::class, AchievementPolicy::class);
        Gate::policy(Announcement::class, AnnouncementPolicy::class);
        Gate::define('manage-users', fn (User $user) => $user->isAdmin());

        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->string('email');

            return Limit::perMinute(5)->by(strtolower($email).'|'.$request->ip());
        });
    }
}
