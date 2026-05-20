<?php

namespace App\Providers;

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

    public function boot(): void
    {
        view()->composer('languages.*', function ($view) {
            if (auth()->check()) {
                $viewName = $view->getName(); // e.g., "languages.cpp.index"
                $parts = explode('.', $viewName);
                $lang = $parts[1] ?? null; // "cpp"
                
                if ($lang) {
                    $completedSections = \App\Models\UserProgress::where('user_id', auth()->id())
                        ->where('language', $lang)
                        ->pluck('section')
                        ->toArray();
                    $view->with('completedSections', $completedSections);
                }
            } else {
                $view->with('completedSections', []);
            }
        });
    }
}
