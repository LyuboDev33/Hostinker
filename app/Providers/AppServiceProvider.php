<?php

namespace App\Providers;

use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped('user.view.data', function () {
            return [
                'isAdmin' => $this->isAdmin(),
                'profilePicture' => $this->profilePicture(),
            ];
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with(app('user.view.data'));
        });
    }

    /**
     * Determine whether the authenticated user is a super admin.
     *
     * @return bool
     */
    private function isAdmin(): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        return Cache::remember("user:{$user->id}:is_admin", now()->addHour(), function () use ($user) {
            return $user->roles()->where('role_name', Role::SUPER_ADMIN)->exists();
        });
    }

    /**
     * Return the authenticated user's profile picture.
     *
     * @return string
     */
    private function profilePicture(): string
    {
        $user = Auth::user();

        if (! $user || empty($user->profile_pic)) {
            return asset('/assets/img/avatar-default-image.webp');
        }

        return Cache::remember("user:{$user->id}:profile_picture:{$user->profile_pic}", now()->addDay(), function () use ($user) {
            $path = '/assets/img/dashboard/profile_pics/' . $user->profile_pic;

            return file_exists(public_path($path))
                ? asset($path)
                : asset('/assets/img/avatar-default-image.webp');
        });
    }
}
