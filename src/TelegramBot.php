<?php

namespace Moetain\TelegramBot;

use GuzzleHttp\Client;
use Exception;

class TelegramBot
{
    protected string $token;
    protected ?string $defaultChatId;
    protected string $baseUrl;
    protected Client $client;

    public function __construct(array $config)
    {
        $this->token = $config['token'] ?? '';
        $this->defaultChatId = $config['default_chat_id'] ?? null;
        $this->baseUrl = ($config['base_url'] ?? 'https://api.telegram.org/bot') . $this->token . '/';
        $this->client = new Client();
    }

    /**
     * Send a message to a specific chat.
     */
    public function sendMessage(string $text, ?string $chatId = null, array $params = []): array
    {
        $targetChatId = $chatId ?: $this->defaultChatId;

        if (!$targetChatId) {
            throw new Exception("Telegram Chat ID is not specified.");
        }

        if (!$this->token) {
            throw new Exception("Telegram Bot Token is not configured.");
        }

        return $this->request('sendMessage', array_merge([
            'chat_id' => $targetChatId,
            'text' => $text,
            'parse_mode' => 'HTML',
        ], $params));
    }

    /**
     * Internal request handler.
     */
    protected function request(string $method, array $params = []): array
    {
        $response = $this->client->post($this->baseUrl . $method, [
            'json' => $params,
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }
}
