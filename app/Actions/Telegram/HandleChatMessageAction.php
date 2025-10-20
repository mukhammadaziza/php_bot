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

class HandleChatMessageAction extends BaseAction
{
    public function handle(TelegraphChat $chat, $text)
    {
        $message = trim($text->value());
        $teacher = Teacher::where('teacher_code', $message)->first();

        if ($message === 'Teachers') {
            $chat->message('O\'qituvchi promokodini jo\'nating:')->send();
        } else if($teacher) {
            $teacherInfo = "<b>O'qituvchi ma'lumotlari:</b>\n";
            $teacherInfo .= "<b>Ismi:</b> " . $teacher->first_name . "\n";
            $teacherInfo .= "<b>Familiyasi:</b> " . $teacher->last_name . "\n";
            $teacherInfo .= "<b>O'qituvchi haqida:</b> " . $teacher->bio . "\n";
            $teacherInfo .= "<b>O'qituvchi haqida quyidagi videoda tanishing:</b>\n";

            $chat->message($teacherInfo)->send();
            $chat->video($teacher->video_path)->send();
        } else {
            $chat->message("Hech narsa topilmadi: $message")->send();
        }
    }
}