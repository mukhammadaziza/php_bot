<?php

namespace App\Telegram;

use App\Actions\Telegram\HandleChatMessageAction;
use App\Actions\Telegram\StartCommandAction;
use DefStudio\Telegraph\Handlers\WebhookHandler;


class Handler extends WebhookHandler
{
    public function start(): void
    {
        app(StartCommandAction::class)->execute($this->chat);
    }

    public function handleChatMessage($text): void
    {
        app(HandleChatMessageAction::class)->execute($this->chat, $text);
    }
}
