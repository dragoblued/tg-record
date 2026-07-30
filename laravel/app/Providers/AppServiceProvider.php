<?php

namespace App\Providers;

use App\Repositories\ServiceRepository;
use App\Repositories\SlotRepository;
use App\Repositories\UserRepository;
use App\Services\Contracts\MessageServiceInterface;
use App\Services\MessageService;
use App\Services\SlotService;
use App\Services\TelegramService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(TelegramService::class);
        $this->app->singleton(SlotRepository::class);
        $this->app->singleton(ServiceRepository::class);
        $this->app->singleton(UserRepository::class);
        $this->app->singleton(SlotService::class);
        $this->app->bind(MessageServiceInterface::class, MessageService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
    }
}
