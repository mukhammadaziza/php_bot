<?php

namespace App\Actions\Teacher;

use App\Actions\BaseAction;
use App\Models\Teacher;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class StoreTeacherAction extends BaseAction
{
    /**
     * @param array $data
     * @return Teacher|null
     */
    public function handle(array $data)
    {
        // dd($data['video_path']);
        if (isset($data['video_path'])) {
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

        Teacher::create($data);
    }
}
