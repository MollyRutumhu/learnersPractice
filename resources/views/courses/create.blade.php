<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            Add New Course
        </h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('courses.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-gray-700 font-medium">Class</label>
                <select name="classe_id"
                    class="w-full border rounded px-3 py-2 @error('classe_id') border-red-500 @else border-gray-300 @enderror">
                    <option value="">Select Class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ old('classe_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->title }} - {{ $class->student->name }} {{ $class->student->surname }}
                        </option>
                    @endforeach
                </select>

                @error('classe_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Course Name</label>
                <input type="text" name="name"
                    value="{{ old('name') }}"
                    class="w-full border rounded px-3 py-2 @error('name') border-red-500 @else border-gray-300 @enderror">

                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Code</label>
                <input type="text" name="code"
                    value="{{ old('code') }}"
                    class="w-full border rounded px-3 py-2 @error('code') border-red-500 @else border-gray-300 @enderror">

                @error('code')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Description</label>
                <textarea name="description"
                    class="w-full border rounded px-3 py-2 @error('description') border-red-500 @else border-gray-300 @enderror">{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-between mt-6">
                <a href="{{ route('courses.index') }}"
                   class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Back
                </a>

                <button type="submit"
                    class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                    Save Course
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
