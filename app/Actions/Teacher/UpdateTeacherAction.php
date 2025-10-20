<?php

namespace App\Actions\Teacher;

use App\Actions\BaseAction;
use App\Models\Teacher;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdateTeacherAction extends BaseAction
{
    /**
     * @param Teacher $teacher
     * @param array $data
     */
    public function handle(Teacher $teacher, array $data)
    {
        if (isset($data['video_path'])) {

            if ($teacher->video_path) {
                $videoFileName = basename($teacher->video_path);
                Storage::disk('public')->delete('teachers/videos/' . $videoFileName);
            }

            $extension = $data['video_path']->getClientOriginalExtension();
            $fileName = $data['teacher_code'] . '_' . Str::random(8) . '.' . $extension;

            $videoPath = Storage::disk('public')->putFileAs(
                'teachers/videos',
                $data['video_path'],
                $fileName
            );

            $baseUrl = config('app.url');
            $data['video_path'] = $baseUrl . '/storage/' . $videoPath;
        }

        $teacher->update($data);
    }
}
