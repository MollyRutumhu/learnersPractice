<h1>Edit Student</h1>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')  <!-- Important for Laravel to recognize this as an update -->

    <label>Title:</label><br>
    <input type="text" name="title" value="{{ $student->title }}"><br><br>

    <label>Name:</label><br>
    <input type="text" name="name" value="{{ $student->name }}"><br><br>

    <label>Surname:</label><br>
    <input type="text" name="surname" value="{{ $student->surname }}"><br><br>

    <label>Cellphone:</label><br>
    <input type="text" name="cellphone" value="{{ $student->cellphone }}"><br><br>

    <label>ID Number:</label><br>
    <input type="text" name="idnumber" value="{{ $student->idnumber }}"><br><br>

    <label>Address:</label><br>
    <input type="text" name="address" value="{{ $student->address }}"><br><br>

    <button type="submit">Update Student</button>
</form>

<br>
<a href="{{ route('students.index') }}">Back to Students</a>