<?php

namespace App\Providers;

use App\Models\ContactMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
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
        // Pagination bergaya panel admin (resources/views/pagination/meg.blade.php)
        Paginator::defaultView('pagination.meg');
        Paginator::defaultSimpleView('pagination.meg');

        // Jumlah pesan belum dibaca untuk badge di sidebar admin
        View::composer('layouts.admin', function ($view) {
            $view->with('unreadCount', auth()->check() ? ContactMessage::unread()->count() : 0);
        });
    }
}
