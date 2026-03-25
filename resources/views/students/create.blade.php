<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            Add New Student
        </h1>
        <!-- ERROR MESSAGES -->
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
        <form action="{{ route('students.store') }}" method="POST" class="space-y-4">
            @csrf
            <!-- Title -->
            <div>
                <label class="block text-gray-700 font-medium">Title</label>
                <input type="text" name="title"
                    value="{{ old('title') }}"
                    class="w-full border rounded px-3 py-2 
                    @error('title') border-red-500 @else border-gray-300 @enderror">
            </div>
            <!-- Name -->
            <div>
                <label class="block text-gray-700 font-medium">Name</label>
                <input type="text" name="name"
                    value="{{ old('name') }}"
                    class="w-full border rounded px-3 py-2 
                    @error('name') border-red-500 @else border-gray-300 @enderror">
            </div>
            <!-- Surname -->
            <div>
                <label class="block text-gray-700 font-medium">Surname</label>
                <input type="text" name="surname"
                    value="{{ old('surname') }}"
                    class="w-full border rounded px-3 py-2 
                    @error('surname') border-red-500 @else border-gray-300 @enderror">
            </div>
            <!-- Cellphone -->
            <div>
                <label class="block text-gray-700 font-medium">Cellphone</label>
                <input type="text" name="cellphone"
                    value="{{ old('cellphone') }}"
                    class="w-full border rounded px-3 py-2 
                    @error('cellphone') border-red-500 @else border-gray-300 @enderror">

                @error('cellphone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <!-- ID Number -->
            <div>
                <label class="block text-gray-700 font-medium">ID Number</label>
                <input type="text" name="idnumber"
                    value="{{ old('idnumber') }}"
                    class="w-full border rounded px-3 py-2 
                    @error('idnumber') border-red-500 @else border-gray-300 @enderror">

                @error('idnumber')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <!-- Address -->
            <div>
                <label class="block text-gray-700 font-medium">Address</label>
                <input type="text" name="address"
                    value="{{ old('address') }}"
                    class="w-full border rounded px-3 py-2 
                    @error('address') border-red-500 @else border-gray-300 @enderror">
            </div>
            <!-- BUTTONS -->
            <div class="flex justify-between mt-6">
                <a href="{{ route('students.index') }}"
                   class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Back
                </a>

                <button type="submit"
                    class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                    Save Student
                </button>
            </div>
        </form>
    </div>
</x-app-layout>