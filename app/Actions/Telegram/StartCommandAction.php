<?php 

namespace App\Actions\Telegram;

use App\Actions\BaseAction;
use App\Models\Teacher;
use DefStudio\Telegraph\Handlers\WebhookHandler;
use Illuminate\Support\Facades\Cache;
use App\Models\User;
use DefStudio\Telegraph\Facades\Telegraph;
use Illuminate\Support\Stringable;
use Illuminate\Support\Facades\Log;
use DefStudio\Telegraph\Models\TelegraphBot;
use DefStudio\Telegraph\Keyboard\Button;
use DefStudio\Telegraph\Keyboard\Keyboard;
use DefStudio\Telegraph\Keyboard\ReplyKeyboard;
use DefStudio\Telegraph\Models\TelegraphChat;
use DefStudio\Telegraph\Keyboard\ReplyButton;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StartCommandAction extends BaseAction
{
    public function handle(TelegraphChat $chat)
    {
        $chat->message('Xush kelibsiz! Siz bu yerda o\'qituvchilar haqida ma\'lumot olishingiz mumkin')
            ->replyKeyboard(ReplyKeyboard::make()->buttons([
                ReplyButton::make('Teachers')
            ]))->send();
    }
}