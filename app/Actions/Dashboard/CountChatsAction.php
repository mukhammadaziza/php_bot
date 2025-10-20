<?php

namespace App\Actions\Dashboard;

use App\Actions\BaseAction;
use DefStudio\Telegraph\Models\TelegraphChat;

class CountChatsAction extends BaseAction
{
    /**
     * @GetChatsAction constructor.
     */
    public function __construct()
    {
        $this->useTransactions = false;
    }

    public function handle()
    {
        return TelegraphChat::all()->count();
    }
}
