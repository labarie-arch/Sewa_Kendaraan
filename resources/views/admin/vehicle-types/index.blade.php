@extends('layouts.admin')

@section('title', 'Jenis Kendaraan')

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Admin /</span> Jenis Kendaraan
    </h4>

    <!-- Add Button -->
    <div class="mb-4">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#typeModal"
            onclick="resetForm()">
            <i class='bx bx-plus'></i> Tambah Jenis
        </button>
    </div>

    <!-- Vehicle Types Table -->
    <div class="card">
        <h5 class="card-header">Daftar Jenis Kendaraan</h5>
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Kendaraan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($vehicleTypes as $type)
                        <tr>
                            <td><strong>{{ $type->name }}</strong></td>
                            <td>{{ $type->description ?? '-' }}</td>
                            <td><span class="badge bg-label-info">{{ $type->vehicles_count ?? 0 }}</span></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-icon btn-outline-primary"
                                    onclick="editType({{ $type->id }})" title="Edit">
                                    <i class='bx bx-edit'></i>
                                </button>
                                <form action="{{ route('admin.vehicle-types.destroy', $type) }}" method="POST" class="d-inline"
                                    onsubmit="return confirmDelete(event)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Hapus">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada jenis kendaraan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Type Modal -->
    <div class="modal fade" id="typeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="typeForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Tambah Jenis Kendaraan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Jenis</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const types = @json($vehicleTypes);

        function resetForm() {
            document.getElementById('typeForm').reset();
            document.getElementById('typeForm').action = "{{ route('admin.vehicle-types.store') }}";
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('modalTitle').textContent = 'Tambah Jenis Kendaraan';
        }

        function editType(id) {
            const type = types.find(t => t.id === id);
            if (!type) return;

            document.getElementById('modalTitle').textContent = 'Edit Jenis Kendaraan';
            document.getElementById('typeForm').action = `/admin/vehicle-types/${id}`;
            document.getElementById('formMethod').value = 'PUT';

            document.getElementById('name').value = type.name;
            document.getElementById('description').value = type.description || '';

            new bootstrap.Modal(document.getElementById('typeModal')).show();
        }

        function confirmDelete(event) {
            event.preventDefault();
            const form = event.target;

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Jenis kendaraan yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
            return false;
        }
    </script>
@endsection