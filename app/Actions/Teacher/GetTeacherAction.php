<?php

namespace App\Actions\Teacher;

use App\Actions\BaseAction;
use App\Models\Teacher;

class GetTeacherAction extends BaseAction
{
    /**
     * @GetTeacherAction constructor.
     */
    public function __construct()
    {
        $this->useTransactions = false;
    }

    /**
     * @param Teacher $teacher
     * @return Teacher
     */
    public function handle(Teacher $teacher)
    {
        return $teacher;
    }
}
