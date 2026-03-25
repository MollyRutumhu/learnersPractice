<x-app-layout>
    <div class="max-w-7xl mx-auto p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Students</h1>
        <a href="{{ route('students.create') }}"
            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            + Add New Student
        </a>
        <div class="overflow-x-auto mt-4">
            <table class="min-w-full border border-gray-200 rounded-lg">
                <!-- HEADER -->
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left">Title</th>
                        <th class="px-4 py-2 text-left">Name</th>
                        <th class="px-4 py-2 text-left">Surname</th>
                        <th class="px-4 py-2 text-left">Cellphone</th>
                        <th class="px-4 py-2 text-left">ID Number</th>
                        <th class="px-4 py-2 text-left">Address</th>
                        <th class="px-4 py-2 text-center">Actions</th>
                    </tr>
                </thead>
                <!-- BODY -->
                <tbody>
                    @foreach($students as $student)
                    <tr class="border-t hover:bg-gray-100">

                        <td class="px-4 py-2">{{ $student->title }}</td>
                        <td class="px-4 py-2">{{ $student->name }}</td>
                        <td class="px-4 py-2">{{ $student->surname }}</td>
                        <td class="px-4 py-2">{{ $student->cellphone }}</td>
                        <td class="px-4 py-2">{{ $student->idnumber }}</td>
                        <td class="px-4 py-2">{{ $student->address }}</td>

                        <td class="px-4 py-2 text-center space-x-2">
                            <!-- Edit -->
                            <a href="{{ route('students.edit', $student->id) }}"
                            class="bg-blue-500 text-black px-3 py-1 rounded hover:bg-blue-600">
                                Edit
                            </a>
                            <!-- Delete -->
                            <form action="{{ route('students.destroy', $student->id) }}"
                                method="POST"
                                class="inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-red-500 text-red-200 px-3 py-1 rounded hover:bg-red-600">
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
