@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
@include('partials.flash')

<h3 class="mb-3">Dashboard Admin</h3>

<div class="row g-3 mb-4">
    @foreach ([
        ['Total mobil', $statistik['mobil'], 'bi-car-front', 'primary', route('admin.cars.index')],
        ['Mobil tersedia', $statistik['tersedia'], 'bi-check-circle', 'success', route('admin.cars.index', ['status' => 'tersedia'])],
        ['Pesanan menunggu', $statistik['pesanan_baru'], 'bi-hourglass-split', 'warning', route('admin.orders.index', ['status' => 'Pending'])],
        ['Jumlah buyer', $statistik['buyer'], 'bi-people', 'info', route('admin.users.index', ['role' => 'buyer'])],
    ] as [$label, $nilai, $ikon, $warna, $url])
        <div class="col-6 col-lg-3">
            <a href="{{ $url }}" class="card border-0 shadow-sm text-decoration-none h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi {{ $ikon }} fs-2 text-{{ $warna }}"></i>
                    <div>
                        <div class="fs-4 fw-semibold text-body">{{ $nilai }}</div>
                        <div class="small text-muted">{{ $label }}</div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
    {{-- [SOAL 3] Tambahan card ke-5: Total Nilai Mobil Tersedia (format Rupiah) --}}
    {{-- Kode awal: hanya 4 card (berakhir tepat di @endforeach) --}}
    {{-- Fungsi: menampilkan total harga mobil tersedia memakai helper rupiah() dengan gaya card yang sama --}}
    <div class="col-12">
        <a href="{{ route('admin.cars.index', ['status' => 'tersedia']) }}" class="card border-0 shadow-sm text-decoration-none h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <i class="bi bi-cash-stack fs-2 text-success"></i>
                <div>
                    <div class="fs-4 fw-semibold text-body">{{ rupiah($statistik['nilai_tersedia']) }}</div>
                    <div class="small text-muted">Total Nilai Mobil Tersedia</div>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between">
                <strong>Pesanan terbaru</strong>
                <a href="{{ route('admin.orders.index') }}" class="small">Lihat semua</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($pesananTerbaru as $order)
                    <li class="list-group-item d-flex justify-content-between">
                        <span><strong>{{ $order->user->name }}</strong> &rarr; {{ $order->car->nama_lengkap }}</span>
                        <span class="badge bg-{{ $order->warna_status }}">{{ $order->status_indo }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada pesanan.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-5">
        @include('partials.notifikasi')
    </div>
</div>
@endsection
