<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Teacher Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mt-6 flex justify-end space-x-3">
                        <a href="{{ route('teachers.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                            Back
                        </a>
                        <a href="{{ route('teachers.edit', $teacher) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Edit
                        </a>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Teacher ID:</p>
                            <p class="text-lg font-medium">{{ $teacher->id }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Teacher Full Name:</p>
                            <p class="text-lg font-medium">{{ $teacher->first_name }} {{ $teacher->last_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Teacher Code:</p>
                            <p class="text-lg font-medium">{{ $teacher->teacher_code }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Updated at:</p>
                            <p class="text-lg font-medium">{{ date('Y-m-d', strtotime($teacher->updated_at)) }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Bio:</p>
                            <p class="text-gray-800 whitespace-pre-line">{{ $teacher->bio ?? 'No bio provided.' }}</p>
                        </div>

                        @if($teacher->video_path)
                            <div>
                                <p class="text-sm text-gray-500 mb-2">Video:</p>
                                <video class="w-full rounded-lg shadow" controls>
                                    <source src="{{ $teacher->video_path }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        @endif
                    </div>

                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
