@extends('layouts.admin')

@section('title', 'Kelola Kendaraan')

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Admin /</span> Kendaraan
    </h4>

    <!-- Add Vehicle Button -->
    <div class="mb-4">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#vehicleModal"
            onclick="resetForm()">
            <i class='bx bx-plus'></i> Tambah Kendaraan
        </button>
    </div>

    <!-- Vehicles Table -->
    <div class="card">
        <h5 class="card-header">Daftar Kendaraan</h5>
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Plat Nomor</th>
                        <th>Harga/Hari</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($vehicles as $vehicle)
                        <tr>
                            <td>
                                @if($vehicle->image)
                                    <img src="{{ asset('storage/' . $vehicle->image) }}" alt="{{ $vehicle->name }}" class="rounded"
                                        width="50">
                                @else
                                    <span class="badge bg-label-secondary">No Photo</span>
                                @endif
                            </td>
                            <td><strong>{{ $vehicle->name }}</strong></td>
                            <td>{{ $vehicle->vehicleType->name }}</td>
                            <td>{{ $vehicle->plate_number }}</td>
                            <td>Rp {{ number_format($vehicle->daily_price, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $vehicle->stock > 0 ? 'bg-label-success' : 'bg-label-danger' }}">
                                    {{ $vehicle->stock }}
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-icon btn-outline-primary"
                                    onclick="editVehicle({{ $vehicle->id }})" title="Edit">
                                    <i class='bx bx-edit'></i>
                                </button>
                                <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" method="POST" class="d-inline"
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
                            <td colspan="7" class="text-center">Belum ada kendaraan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Vehicle Modal -->
    <div class="modal fade" id="vehicleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="vehicleForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Tambah Kendaraan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Jenis Kendaraan</label>
                            <select name="vehicle_type_id" id="vehicle_type_id" class="form-select" required>
                                <option value="">Pilih Jenis</option>
                                @foreach($vehicleTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Kendaraan</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Plat Nomor</label>
                            <input type="text" name="plate_number" id="plate_number" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga Sewa per Hari (Rp)</label>
                            <input type="number" name="daily_price" id="daily_price" class="form-control" required min="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stock" id="stock" class="form-control" required min="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Foto</label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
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
        // Vehicles data for edit
        const vehicles = @json($vehicles);

        function resetForm() {
            document.getElementById('vehicleForm').reset();
            document.getElementById('vehicleForm').action = "{{ route('admin.vehicles.store') }}";
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('modalTitle').textContent = 'Tambah Kendaraan';
        }

        function editVehicle(id) {
            const vehicle = vehicles.find(v => v.id === id);
            if (!vehicle) return;

            document.getElementById('modalTitle').textContent = 'Edit Kendaraan';
            document.getElementById('vehicleForm').action = `/admin/vehicles/${id}`;
            document.getElementById('formMethod').value = 'PUT';

            document.getElementById('vehicle_type_id').value = vehicle.vehicle_type_id;
            document.getElementById('name').value = vehicle.name;
            document.getElementById('plate_number').value = vehicle.plate_number;
            document.getElementById('daily_price').value = vehicle.daily_price;
            document.getElementById('stock').value = vehicle.stock;

            new bootstrap.Modal(document.getElementById('vehicleModal')).show();
        }

        function confirmDelete(event) {
            event.preventDefault();
            const form = event.target;

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Kendaraan yang dihapus tidak dapat dikembalikan!",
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