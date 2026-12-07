@extends('base.app')

@section('title', 'Hasil Kurasi')

@section('content')
    <div class="container-fluid p-0">
        <div class="row no-gutters">
            @include('layouts.sidebar')

            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0 dashboard-main">
                @include('layouts.navbar')

                <div class="dashboard-content">
                    <div class="page-header-bar">
                        <div>
                            <h1 class="page-title">Hasil Kurasi</h1>
                            <p class="page-subtitle">Daftar periode kurasi yang telah selesai dinilai beserta laporan pemeringkatan kelayakan retail.</p>
                        </div>
                    </div>

                    @if(session('error'))
                        <div class="alert-institutional alert-institutional--danger mb-4" role="alert">
                            <i data-lucide="alert-circle" aria-hidden="true"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    <div class="row">
                        @forelse($periodes as $periode)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 card-hover-up mb-0">
                                    <div class="card-body d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-start mb-3" style="gap: 12px;">
                                                <h2 class="font-weight-bold mb-0" style="font-size: var(--font-size-lg); color: var(--color-ink-primary);">
                                                    {{ $periode->nama_periode }}
                                                </h2>
                                                <span class="status-badge status-badge--success">
                                                    <i data-lucide="check-circle" aria-hidden="true"></i>
                                                    <span>Selesai</span>
                                                </span>
                                            </div>

                                            <div class="mb-4 d-flex flex-column" style="gap: 8px; font-size: var(--font-size-sm); color: var(--color-ink-secondary);">
                                                <div class="d-flex align-items-center">
                                                    <i data-lucide="calendar" class="lucide-sm mr-2" aria-hidden="true"></i>
                                                    <span>{{ \Carbon\Carbon::parse($periode->tanggal_kurasi)->translatedFormat('d F Y') }}</span>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <i data-lucide="user" class="lucide-sm mr-2" aria-hidden="true"></i>
                                                    <span>Kurator: {{ $periode->kurator->name ?? 'Belum ditentukan' }}</span>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <i data-lucide="package" class="lucide-sm mr-2" aria-hidden="true"></i>
                                                    <span class="tabular-nums">{{ $periode->periode_alternatif_count }} Produk Dikurasi</span>
                                                </div>
                                            </div>
                                        </div>

                                        <a href="{{ route('hasil.detail', $periode->id_periode_kurasi) }}" class="btn-institutional btn-institutional--primary w-100">
                                            <span>Lihat Hasil & Peringkat</span>
                                            <i data-lucide="bar-chart-3" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="bento-card">
                                    <div class="empty-state-box">
                                        <span class="empty-state-icon" aria-hidden="true">
                                            <i data-lucide="bar-chart-3"></i>
                                        </span>
                                        <h2 class="empty-state-title">Belum Ada Hasil Kurasi</h2>
                                        <p class="empty-state-desc">
                                            Daftar ini akan terisi otomatis setelah periode kurasi diselesaikan oleh kurator.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection
