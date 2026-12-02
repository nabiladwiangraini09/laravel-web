<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nabila Dwi Angraini</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>

<body>


    {{-- navigasi --}}
    <nav class="navbar navbar-expand bg-danger navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">UNITAMA</a>
            <div class="navbar-nav ms-auto flex-row">
                <a class="nav-link active" href="{{ route('student.index') }}">Student</a>
                <a class="nav-link" href="{{ route('department.index') }}">Department</a>
                <a class="nav-link" href="{{ route('lecturer.index') }}">Lecturer</a>
            </div>
        </div>
    </nav>


    {{-- title --}}
    <div class="bg-primary py-4 text-center text-white">
        <h1 class="fw-bold">{{ $title ?? 'Data Lecturer' }}</h1>
    </div>

    {{-- content --}}
    <div class="container my-5">
        {{ $slot }}
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
</body>

</html>
