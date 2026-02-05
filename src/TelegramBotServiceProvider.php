<?php

namespace Moetain\TelegramBot;

use Illuminate\Support\ServiceProvider;

class TelegramBotServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/telegram-bot.php', 'telegram-bot');

        $this->app->singleton('telegram-bot', function ($app) {
            return new TelegramBot($app['config']['telegram-bot']);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/telegram-bot.php' => config_path('telegram-bot.php'),
            ], 'telegram-bot-config');
        }
    }
}
