<?php

namespace App\Actions\Teacher;

use App\Actions\BaseAction;
use App\Models\Teacher;

class GetTeachersAction extends BaseAction
{
    /**
     * @GetTeachersAction constructor.
     */
    public function __construct()
    {
        $this->useTransactions = false;
    }

    public function handle()
    {
        return Teacher::all();
    }
}
