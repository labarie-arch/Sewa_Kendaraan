@extends('layouts.user')

@section('title', 'Riwayat Penyewaan')

@section('content')
    <h4 class="mb-4">Riwayat Penyewaan Saya</h4>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Kendaraan</th>
                        <th>Jenis</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rentals as $rental)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($rental->vehicle->image)
                                        <img src="{{ asset('storage/' . $rental->vehicle->image) }}"
                                            alt="{{ $rental->vehicle->name }}" class="rounded me-2" width="40">
                                    @endif
                                    <strong>{{ $rental->vehicle->name }}</strong>
                                </div>
                            </td>
                            <td>{{ $rental->vehicle->vehicleType->name }}</td>
                            <td>{{ $rental->start_date->format('d/m/Y') }}</td>
                            <td>{{ $rental->end_date->format('d/m/Y') }}</td>
                            <td>Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                            <td>
                                @if($rental->status === 'booked')
                                    <span class="badge bg-info">Booked</span>
                                @elseif($rental->status === 'ongoing')
                                    <span class="badge bg-warning">Ongoing</span>
                                @elseif($rental->status === 'returned')
                                    <span class="badge bg-success">Returned</span>
                                @else
                                    <span class="badge bg-danger">Cancelled</span>
                                @endif
                            </td>
                            <td>
                                @if($rental->status === 'booked')
                                    <form action="{{ route('user.cancel', $rental) }}" method="POST" class="d-inline"
                                        onsubmit="return confirmCancel(event)">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class='bx bx-x'></i> Batal
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class='bx bx-history bx-lg text-muted mb-2 d-block'></i>
                                <p class="text-muted mb-0">Belum ada riwayat penyewaan</p>
                                <a href="{{ route('user.catalog') }}" class="btn btn-sm btn-primary mt-3">
                                    Lihat Katalog
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function confirmCancel(event) {
            event.preventDefault();
            const form = event.target;

            Swal.fire({
                title: 'Batalkan Penyewaan?',
                text: "Apakah Anda yakin ingin membatalkan penyewaan ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#696cff',
                confirmButtonText: 'Ya, Batalkan!',
                cancelButtonText: 'Tidak'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
            return false;
        }
    </script>
@endsection