<?php

namespace App\Actions\Teacher;

use App\Actions\BaseAction;
use App\Models\Teacher;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DeleteTeacherAction extends BaseAction
{
    /**
     * @param Teacher $teacher
     */
    public function handle(Teacher $teacher)
    {
        $videoFileName = basename($teacher->video_path);
        Storage::disk('public')->delete('teachers/videos/' . $videoFileName);

        $teacher->delete();
    }
}
