@extends('layouts.admin')

@section('title', 'Kelola Penyewaan')

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Admin /</span> Penyewaan
    </h4>

    <!-- Rentals Table -->
    <div class="card">
        <h5 class="card-header">Daftar Penyewaan</h5>
        <div class="table-responsive" style="overflow: visible;">
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Penyewa</th>
                            <th>Kendaraan</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @forelse($rentals as $rental)
                            <tr>
                                <td><strong>{{ $rental->id }}</strong></td>
                                <td>{{ $rental->user->name }}</td>
                                <td>{{ $rental->vehicle->name }}</td>
                                <td>{{ $rental->start_date->format('d/m/Y') }}</td>
                                <td>{{ $rental->end_date->format('d/m/Y') }}</td>
                                <td>Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                                <td>
                                    @if($rental->status === 'booked')
                                        <span class="badge bg-label-info">Booked</span>
                                    @elseif($rental->status === 'ongoing')
                                        <span class="badge bg-label-warning">Ongoing</span>
                                    @elseif($rental->status === 'returned')
                                        <span class="badge bg-label-success">Returned</span>
                                    @else
                                        <span class="badge bg-label-danger">Cancelled</span>
                                    @endif
                                </td>
                                <td>
                                    @if($rental->status !== 'returned' && $rental->status !== 'cancelled')
                                        <div class="dropstart">
                                            <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle"
                                                data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false">
                                                Ubah Status
                                            </button>
                                            <ul class="dropdown-menu">
                                                @if($rental->status === 'booked')
                                                    <li>
                                                        <a class="dropdown-item" href="#" onclick="updateStatus({{ $rental->id }}, 'ongoing')">
                                                            <i class='bx bx-play-circle'></i> Set Ongoing
                                                        </a>
                                                    </li>
                                                @endif
                                                @if($rental->status === 'ongoing')
                                                    <li>
                                                        <a class="dropdown-item" href="#" onclick="updateStatus({{ $rental->id }}, 'returned')">
                                                            <i class='bx bx-check-circle'></i> Set Returned
                                                        </a>
                                                    </li>
                                                @endif
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#"
                                                        onclick="updateStatus({{ $rental->id }}, 'cancelled')">
                                                        <i class='bx bx-x-circle'></i> Cancel
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Belum ada penyewaan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Status Update Form (hidden) -->
    <form id="statusForm" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="status" id="statusValue">
    </form>

    <script>
        function updateStatus(rentalId, status) {
            event.preventDefault();

            const statusText = {
                'ongoing': 'Ongoing',
                'returned': 'Returned',
                'cancelled': 'Cancelled'
            };

            Swal.fire({
                title: 'Konfirmasi',
                text: `Ubah status menjadi ${statusText[status]}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#696cff',
                cancelButtonColor: '#8592a3',
                confirmButtonText: 'Ya, Ubah!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById('statusForm');
                    form.action = `/admin/rentals/${rentalId}/status`;
                    document.getElementById('statusValue').value = status;
                    form.submit();
                }
            });
        }
    </script>
@endsection