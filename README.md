# Laravel Telegram Bot

A simple, lightweight Laravel package to interact with the Telegram Bot API.

## 🚀 Features

- **Simple Messaging**: Send text messages easily via Facade or Dependency Injection.
- **Configurable**: Manage bot tokens and default chat IDs through config or environment variables.
- **HTML/Markdown Support**: Built-in support for message formatting.

## 📦 Installation

Install the package via composer:

```bash
composer require moetain/laravel-telegram-bot
```

## ⚙️ Configuration

Publish the configuration file:

```bash
php artisan vendor:publish --tag="telegram-bot-config"
```

Add your bot token and default chat ID to your `.env` file:

```env
TELEGRAM_BOT_TOKEN=your_bot_token_here
TELEGRAM_DEFAULT_CHAT_ID=your_chat_id_here
```

## 🛠 Usage

### Via Facade

```php
use Moetain\TelegramBot\Facades\TelegramBot;

TelegramBot::sendMessage("Hello from Laravel!");
```

### Sending to a specific chat

```php
TelegramBot::sendMessage("Private message", "123456789");
```

### With additional parameters

```php
TelegramBot::sendMessage("<b>Bold Text</b>", null, [
    'parse_mode' => 'HTML',
    'disable_notification' => true,
]);
```

## 📄 License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
# laravel-telegram-bot
