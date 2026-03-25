<h1>Edit Class</h1>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('classes.update', $class->id) }}" method="POST">
    @csrf
    @method('PUT')  <!-- Important for Laravel to recognize this as an update -->

    <label>Student:</label><br>
    <select name="student_id">
        <option value="">Select Student</option>
        @foreach($students as $student)
            <option value="{{ $student->id }}" {{ $class->student_id == $student->id ? 'selected' : '' }}>
                {{ $student->name }} {{ $student->surname }}
            </option>
        @endforeach
    </select><br><br>

    <label>Title:</label><br>
    <input type="text" name="title" value="{{ $class->title }}"><br><br>

    <label>Description:</label><br>
    <textarea name="description">{{ $class->description }}</textarea><br><br>

    <button type="submit">Update Class</button>
</form>

<br>
<a href="{{ route('classes.index') }}">Back to Classes</a>
