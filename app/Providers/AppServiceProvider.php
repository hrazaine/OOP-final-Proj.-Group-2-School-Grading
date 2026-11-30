<?php

namespace App\Providers;

use App\Models\Assessment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::composer('layouts.navbar', function ($view): void {
            $user = Auth::user();

            if (! $user instanceof User || ! $user->isStudent()) {
                $view->with(['headerTasks' => collect(), 'headerTaskCount' => 0]);

                return;
            }

            $tasks = Assessment::query()
                ->whereHas('students', fn ($query) => $query->where('users.id', $user->id));

            $headerTaskCount = (clone $tasks)->count();
            $headerTasks = $tasks
                ->with('user:id,name')
                ->latest()
                ->limit(5)
                ->get();

            $view->with(compact('headerTasks', 'headerTaskCount'));
        });
    }
}
