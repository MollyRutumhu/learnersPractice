<x-app-layout>

<div class="max-w-2xl mx-auto p-6">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        Add New Class
    </h1>

    <!-- ERRORS -->
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM -->
    <form action="{{ route('classes.store') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Student Dropdown -->
        <div>
            <label class="block text-gray-700 font-medium">Student</label>

            <select name="student_id"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">

                <option value="">Select Student</option>

                @foreach($students as $student)
                    <option value="{{ $student->id }}"
                        {{ old('student_id') == $student->id ? 'selected' : '' }}>
                        {{ $student->name }} {{ $student->surname }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- Title -->
        <div>
            <label class="block text-gray-700 font-medium">Title</label>
            <input type="text" name="title"
                   value="{{ old('title') }}"
                   class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Description -->
        <div>
            <label class="block text-gray-700 font-medium">Description</label>
            <textarea name="description"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
        </div>

        <!-- BUTTONS -->
        <div class="flex justify-between mt-6">

            <a href="{{ route('classes.index') }}"
               class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Back
            </a>

            <button type="submit"
                class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                Save Class
            </button>

        </div>

    </form>

</div>

</x-app-layout>