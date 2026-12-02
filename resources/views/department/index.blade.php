<x-layouts.app>
    <x-slot:title>Department</x-slot:title>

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

    <!-- Tombol Create Department -->
    <div class="mb-3">
        <a href="{{ route('department.create') }}" class="btn btn-primary">Create Department</a>
    </div>

    <!-- Tabel Data Department -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle table-hover">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Name</th>
                    <th style="width: 160px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($departments as $Department)
                    <tr>
                        <td>{{ $departments->firstItem() + $loop->index }}</td>
                        <td>{{ $Department->name }}</td>
                        <td>
                            <!-- Tombol Edit (Kuning) -->
                            <a href="{{ route('department.edit', $Department->id) }}"
                                class="btn btn-warning btn-sm text-white fw-bold">Edit</a>

                            <!-- Tombol Delete (Merah) -->
                            <form action="{{ route('department.destroy', $Department->id) }}" method="POST"
                                class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Belum ada data department.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $departments->links('pagination::bootstrap-5') }}
</x-layouts.app>
