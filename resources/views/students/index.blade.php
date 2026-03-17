<h1>Students</h1>

<a href="{{ route('students.create') }}">Add New Student</a>

<table border="1" cellpadding="5" cellspacing="0">
<thead>
<tr>
    <th>Title</th>
    <th>Name</th>
    <th>Surname</th>
    <th>Cellphone</th>
    <th>ID Number</th>
    <th>Address</th>
    <th>Actions</th> <!-- NEW COLUMN -->
    </tr>
    </thead>
    <tbody>
@foreach($students as $student)
<tr>
<td>{{ $student->title }}</td>
<td>{{ $student->name }}</td>
<td>{{ $student->surname }}</td>
<td>{{ $student->cellphone }}</td>
<td>{{ $student->idnumber }}</td>
<td>{{ $student->address }}</td>
<td>
    <a href="{{ route('students.edit', $student->id) }}">Edit</a>
    <!-- Later we can also add Delete here -->
</td>
</tr>
@endforeach
</tbody>
</table>