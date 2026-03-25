from pathlib import Path
import textwrap


OUTPUT_PATH = Path(r"C:\laragon\www\learners\learners-fundamentals.pdf")

CONTENT = """
Learners Laravel App Fundamentals

The most important "fundamentals" in your app are the lines that show the Laravel flow:

route -> controller -> model -> database -> view -> auth

Here are the best places in your own code to study.

1. Routes: where the app starts

Look at routes/web.php lines 14 and 21.

Route::middleware('auth')->group(function () {
    Route::resource('students', StudentController::class);
});

Why this matters:
- middleware('auth') means only logged-in users can access student pages.
- Route::resource(...) automatically creates CRUD routes:
  index, create, store, show, edit, update, destroy.

This is the clearest line showing how Laravel wires URLs to controller actions.

2. Controller: where request logic lives

Look at app/Http/Controllers/StudentController.php lines 12, 36, and 66.

public function index(): View
{
    $students = Student::all();
    return view('students.index', compact('students'));
}

This one method teaches a lot:
- Student::all() asks the model for all student records.
- return view(...) sends that data to a Blade template.
- : View is the return type, showing what kind of response this method gives back.

That is the core MVC relationship:
- Controller gets data from Model
- Controller sends data to View

Another key section is validation and saving in StudentController.php line 39:

$data = $request->validate([
    'title'=> 'required|string|max:7',
    'name' => 'required|string|max:255',
    'surname' => 'required|string|max:255',
    'cellphone' => 'required|string|max:20',
    'idnumber' => 'required|string|max:20|unique:students',
    'address' => 'required|string|max:500',
]);

This shows:
- the browser sends a Request
- Laravel validates input before saving
- bad data is stopped early

Then StudentController.php lines 49 to 58:

$student = new Student();
$student->title = $data['title'];
$student->name = $data['name'];
...
$student->save();

This is the model writing to the database.

3. Model: the code version of a database table

Look at app/Models/Student.php lines 9 and 15.

class Student extends Model
{
    protected $fillable = [
        'title',
        'name',
        'surname',
        'cellphone',
        'idnumber',
        'address',
    ];
}

Why this matters:
- Student extends Model means this class represents the students table.
- $fillable lists which fields Laravel is allowed to mass assign.
- This file is your bridge between PHP code and the database.

4. Migration: where the table structure is defined

Look at database/migrations/2026_03_17_081843_create_students_table.php line 14.

Schema::create('students', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('name');
    $table->string('surname');
    $table->string('cellphone');
    $table->string('idnumber');
    $table->string('address');
    $table->timestamps();
});

This is fundamental because it defines the database structure.
Correlation:
- migration creates the table
- model uses the table
- controller saves/fetches from it

5. View: where data becomes HTML

Look at resources/views/students/index.blade.php line 18.

@foreach($students as $student)
<tr>
    <td>{{ $student->title }}</td>
    <td>{{ $student->name }}</td>
    <td>{{ $student->surname }}</td>

Why this matters:
- $students came from the controller
- Blade loops through each student
- {{ }} safely prints values into HTML

This is the last step of the chain:
- DB data -> model -> controller -> Blade view -> browser

6. Authentication: how access is controlled

Look at routes/auth.php line 14 and app/Http/Controllers/Auth/RegisteredUserController.php line 31.

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

And:

$user = User::create([
    'name' => $request->name,
    'email' => $request->email,
    'password' => Hash::make($request->password),
]);

Auth::login($user);

This shows:
- guest users can register/login
- passwords are hashed before saving
- the app logs the user in after registration

That connects directly to your supervisor's authentication/login/register note.

If you only memorize 6 ideas, memorize these:
- routes/web.php line 21: Route::resource(...) = URL mapping
- StudentController.php line 14: Student::all() = read data
- StudentController.php line 15: return view(...) = send data to page
- StudentController.php line 39: $request->validate(...) = protect input
- app/Models/Student.php line 9: extends Model = table representation
- migration file line 14: Schema::create(...) = database blueprint

One important note: there are two lines in your controller that are worth revisiting later.
- StudentController.php line 25: findOrFail($student) is incorrect because $student is already a model from route model binding.
- StudentController.php line 74: unique:students in update() will reject the current student's own idnumber unless you tell Laravel to ignore that record.

In one sentence:

Your app fundamentals are best understood as this chain:

route -> controller -> model -> database -> view -> browser

and authentication wraps around that chain to control who is allowed in.
""".strip()


def escape_pdf_text(value: str) -> str:
    return value.replace("\\", "\\\\").replace("(", "\\(").replace(")", "\\)")


def build_pages(text: str, width: int = 92, lines_per_page: int = 44):
    pages = []
    current = []

    for raw_line in text.splitlines():
        if not raw_line.strip():
            wrapped = [""]
        else:
            wrapped = textwrap.wrap(
                raw_line,
                width=width,
                replace_whitespace=False,
                drop_whitespace=False,
            )
        for line in wrapped:
            current.append(line.rstrip())
            if len(current) >= lines_per_page:
                pages.append(current)
                current = []

    if current:
        pages.append(current)

    return pages


def page_stream(lines):
    y = 790
    commands = ["BT", "/F1 12 Tf", "14 TL"]
    for line in lines:
        commands.append(f"1 0 0 1 50 {y} Tm ({escape_pdf_text(line)}) Tj")
        y -= 16
    commands.append("ET")
    stream = "\n".join(commands).encode("latin-1", errors="replace")
    return stream


def write_pdf(path: Path, text: str):
    pages = build_pages(text)
    objects = []

    def add_object(data: bytes):
        objects.append(data)
        return len(objects)

    font_id = add_object(b"<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>")

    page_ids = []
    content_ids = []
    for lines in pages:
        stream = page_stream(lines)
        content = (
            f"<< /Length {len(stream)} >>\nstream\n".encode("latin-1")
            + stream
            + b"\nendstream"
        )
        content_ids.append(add_object(content))
        page_ids.append(0)

    pages_root_id = add_object(b"")

    for i, content_id in enumerate(content_ids):
        page_obj = (
            f"<< /Type /Page /Parent {pages_root_id} 0 R /MediaBox [0 0 595 842] "
            f"/Resources << /Font << /F1 {font_id} 0 R >> >> /Contents {content_id} 0 R >>"
        ).encode("latin-1")
        page_ids[i] = add_object(page_obj)

    kids = " ".join(f"{page_id} 0 R" for page_id in page_ids)
    objects[pages_root_id - 1] = (
        f"<< /Type /Pages /Count {len(page_ids)} /Kids [{kids}] >>"
    ).encode("latin-1")

    catalog_id = add_object(f"<< /Type /Catalog /Pages {pages_root_id} 0 R >>".encode("latin-1"))

    header = b"%PDF-1.4\n%\xe2\xe3\xcf\xd3\n"
    offsets = []
    body = bytearray()
    for index, obj in enumerate(objects, start=1):
        offsets.append(len(header) + len(body))
        body.extend(f"{index} 0 obj\n".encode("latin-1"))
        body.extend(obj)
        body.extend(b"\nendobj\n")

    xref_offset = len(header) + len(body)
    xref = bytearray()
    xref.extend(f"xref\n0 {len(objects) + 1}\n".encode("latin-1"))
    xref.extend(b"0000000000 65535 f \n")
    for offset in offsets:
        xref.extend(f"{offset:010d} 00000 n \n".encode("latin-1"))

    trailer = (
        f"trailer\n<< /Size {len(objects) + 1} /Root {catalog_id} 0 R >>\n"
        f"startxref\n{xref_offset}\n%%EOF\n"
    ).encode("latin-1")

    path.write_bytes(header + body + xref + trailer)


if __name__ == "__main__":
    OUTPUT_PATH.parent.mkdir(parents=True, exist_ok=True)
    write_pdf(OUTPUT_PATH, CONTENT)
    print(f"Created {OUTPUT_PATH}")
