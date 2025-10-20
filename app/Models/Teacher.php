<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    /**
     * @var string
     */
    protected $table = 'teachers';

    /**
     * @var array
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'bio',
        'teacher_code',
        'video_path'
    ];
}
