<x-app>
    <x-slot:title>Data Student</x-slot:title>

    <!-- Custom CSS untuk efek hover abu-abu tipis & elegan -->
    <style>
        .table-hover tbody tr {
            transition: background-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
            cursor: pointer;
        }

        .table-hover tbody tr:hover {
            background-color: #f8fafc !important;
            /* Warna latar abu-abu sangat muda/bersih */
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            /* Bayangan abu-abu tipis dan halus */
            position: relative;
            z-index: 5;
        }

        /* Memastikan sel (td) transparan agar efek barisnya merata */
        .table-hover tbody tr:hover td {
            background-color: transparent !important;
        }
    </style>

    <!-- Pesan Alert jika ada data yang dihapus/ditambah -->
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tombol Create Student -->
    <div class="mb-3">
        <a href="{{ route('student.create') }}" class="btn btn-primary">Create Student</a>
    </div>

    <!-- Tabel Data Student -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle table-hover">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Name</th>
                    <th>NIM</th>
                    <th style="width: 160px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $students->firstItem() + $loop->index }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->nim }}</td>
                        <td>
                            <!-- Tombol Edit (Kuning) -->
                            <a href="{{ route('student.edit', $student->id) }}"
                                class="btn btn-warning btn-sm text-white fw-bold">Edit</a>

                            <!-- Tombol Delete (Merah) -->
                            <form action="{{ route('student.destroy', $student->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada data student.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $students->links('pagination::bootstrap-5') }}
</x-app>
