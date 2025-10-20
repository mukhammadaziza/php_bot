<?php

namespace App\Http\Controllers\Telegram;

use App\Actions\Dashboard\CountChatsAction;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with chats.
     */
    public function index(
        CountChatsAction $action
    )
    {
        $chatsCount = $action->execute();

        return view('dashboard', compact('chatsCount'));
    }
}
