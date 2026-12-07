<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        View::composer('partials.item-card', function ($view) {
            $attributes = request()->attributes;

            if (! $attributes->has('favorite_ids')) {
                $attributes->set('favorite_ids', Auth::check()
                    ? Auth::user()->favoriteItems()->pluck('items.id')->all()
                    : []);
            }

            $view->with('favoriteIds', $attributes->get('favorite_ids'));
        });
    }
}
