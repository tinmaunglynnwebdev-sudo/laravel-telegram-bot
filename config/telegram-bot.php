<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Telegram Bot Token
    |--------------------------------------------------------------------------
    |
    | Your Telegram Bot Token, provided by @BotFather.
    | Example: 123456:ABC-DEF1234ghIkl-zyx57W2v1u123ew11
    |
    */
    'token' => env('TELEGRAM_BOT_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | Default Chat ID
    |--------------------------------------------------------------------------
    |
    | The default chat ID where messages should be sent if none is specified.
    |
    */
    'default_chat_id' => env('TELEGRAM_DEFAULT_CHAT_ID'),

    /*
    |--------------------------------------------------------------------------
    | API Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL for the Telegram Bot API. By default, it's the official one.
    |
    */
    'base_url' => 'https://api.telegram.org/bot',
];
