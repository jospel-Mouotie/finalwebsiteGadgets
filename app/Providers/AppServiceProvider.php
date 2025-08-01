<?php

namespace App\Providers;

use App\Models\Category;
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
  public function boot()
    {
        // Partage des catégories avec toutes les vues
        view()->composer('*', function ($view) {
            $categories = Category::withCount('products')->orderBy('name')->get();
            $view->with('categories', $categories);
        });
        
    }
}
