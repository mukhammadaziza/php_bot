<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Teachers') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="p-6 bg-white rounded-lg shadow">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-2xl font-semibold">Teachers</h2>
                            <a href="{{ route('teachers.create') }}"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                + Create Teacher
                            </a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 uppercase">ID</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 uppercase">First Name</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 uppercase">Last Name</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 uppercase">Teacher Code</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 uppercase">Created At</th>
                                        <th class="px-6 py-3 text-right text-sm font-semibold text-gray-600 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($teachers as $teacher)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $teacher->id }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $teacher->first_name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $teacher->last_name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $teacher->teacher_code }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ date('Y-m-d', strtotime($teacher->created_at)) }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700 text-right">
                                            <a href="{{ route('teachers.show', $teacher) }}" class="text-blue-600 hover:underline">View</a>
                                            <a href="{{ route('teachers.edit', $teacher) }}" class="ml-3 text-green-600 hover:underline">Edit</a>
                                            <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="ml-3 text-red-600 hover:underline">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
