<x-app-layout>
    <div class="max-w-7xl mx-auto p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">
            Classes
        </h1>
        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        <!-- ADD BUTTON -->
        <a href="{{ route('classes.create') }}"
            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            + Add New Class
        </a>
        <!-- TABLE -->
        <div class="overflow-x-auto mt-4">
            <table class="min-w-full border border-gray-200 rounded-lg">
                <!-- HEADER -->
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left">Student</th>
                        <th class="px-4 py-2 text-left">Title</th>
                        <th class="px-4 py-2 text-left">Description</th>
                        <th class="px-4 py-2 text-center">Actions</th>
                    </tr>
                </thead>
                <!-- BODY -->
                <tbody>
                    @foreach($classes as $class)
                        <tr class="border-t hover:bg-gray-100">
                            <td class="px-4 py-2">
                                {{ $class->student->name }} {{ $class->student->surname }}
                            </td>
                            <td class="px-4 py-2">
                                {{ $class->title }}
                            </td>
                            <td class="px-4 py-2">
                                {{ $class->description }}
                            </td>
                            <td class="px-4 py-2 text-center space-x-2">
                                <!-- Edit -->
                                <a href="{{ route('classes.edit', $class->id) }}"
                                class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                                    Edit
                                </a>
                                <!-- Delete -->
                                <form action="{{ route('classes.destroy', $class->id) }}"
                                    method="POST"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>