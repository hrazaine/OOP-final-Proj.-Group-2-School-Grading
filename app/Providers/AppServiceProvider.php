<?php

namespace App\Providers;

use App\Models\Assessment;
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

            if (! $user) {
                $view->with(['headerTasks' => collect(), 'headerTaskCount' => 0]);

                return;
            }

            $tasks = Assessment::query()->where('type', 'Assignment');

            if ($user->isStudent()) {
                $tasks->whereHas('students', fn ($query) => $query->whereKey($user->id));
            } elseif ($user->isTeacher()) {
                $tasks->where('user_id', $user->id);
            }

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
