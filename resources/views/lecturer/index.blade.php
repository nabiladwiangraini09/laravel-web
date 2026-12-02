<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <a class="btn btn-primary mb-3" href="{{ route('lecturer.create') }}">
        Create Lecturer
    </a>



    <table class="table table-bordered border-dark table-hover">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Nama</th>
                <th scope="col">Department</th>
                <th scope="col">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($lecturers as $lecturer)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $lecturer->name }}</td>
                    <td>{{ $lecturer->department->name ?? '-' }}</td>
                    <td>
                        <a class="btn btn-warning" href="{{ route('lecturer.edit', $lecturer) }}">
                            Edit
                        </a>

                        <form method="POST" action="{{ route('lecturer.destroy', $lecturer) }}" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        Belum ada data Lecturer.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</x-app>
