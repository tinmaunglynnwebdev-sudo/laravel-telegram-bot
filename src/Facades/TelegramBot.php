<?php

namespace Moetain\TelegramBot\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array sendMessage(string $text, ?string $chatId = null, array $params = [])
 * 
 * @see \Moetain\TelegramBot\TelegramBot
 */
class TelegramBot extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'telegram-bot';
    }
}
