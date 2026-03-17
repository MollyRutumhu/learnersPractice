<h1>Add New Student</h1>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('students.store') }}" method="POST">
    @csrf

    <label>Title:</label><br>
    <input type="text" name="title"><br><br>

    <label>Name:</label><br>
    <input type="text" name="name"><br><br>

    <label>Surname:</label><br>
    <input type="text" name="surname"><br><br>

    <label>Cellphone:</label><br>
    <input type="text" name="cellphone"><br><br>

    <label>ID Number:</label><br>
    <input type="text" name="idnumber"><br><br>

    <label>Address:</label><br>
    <input type="text" name="address"><br><br>

    <button type="submit">Save Student</button>
</form>

<br>
<a href="{{ route('students.index') }}">Back</a>