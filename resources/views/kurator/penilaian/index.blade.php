@extends('base.app')

@section('title', 'Tugas Kurasi')

@section('content')
    <div class="container-fluid p-0">
        <div class="row no-gutters">
            @include('layouts.sidebar')

            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0 dashboard-main">
                @include('layouts.navbar')

                <div class="dashboard-content">
                    <div class="page-header-bar">
                        <div>
                            <h1 class="page-title">Tugas Kurasi</h1>
                            <p class="page-subtitle">Daftar periode kurasi yang ditugaskan kepada Anda beserta progres penilaiannya.</p>
                        </div>
                    </div>

                    <div class="row">
                        @forelse($periodes as $periode)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 card-hover-up mb-0">
                                    <div class="card-body d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-start mb-3" style="gap: 12px;">
                                                <h2 class="font-weight-bold text-dark mb-0" style="font-size: var(--font-size-lg);">
                                                    {{ $periode->nama_periode }}
                                                </h2>
                                            @if($periode->status_kurasi == 'berlangsung')
                                                <span class="status-badge status-badge--warning">
                                                    <i data-lucide="activity" aria-hidden="true"></i>
                                                    <span>Berlangsung</span>
                                                </span>
                                            @elseif($periode->status_kurasi == 'selesai')
                                                <span class="status-badge status-badge--success">
                                                    <i data-lucide="check-circle" aria-hidden="true"></i>
                                                    <span>Selesai</span>
                                                </span>
                                            @else
                                                <span class="status-badge status-badge--info">
                                                    <i data-lucide="clock" aria-hidden="true"></i>
                                                    <span>Belum Mulai</span>
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <div class="mb-3 text-muted small">
                                            <div class="d-flex align-items-center mb-1">
                                                <i data-lucide="calendar" class="mr-2" style="width: 14px; height: 14px;"></i>
                                                {{ \Carbon\Carbon::parse($periode->tanggal_kurasi)->translatedFormat('d F Y') }}
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <i data-lucide="user" class="mr-2" style="width: 14px; height: 14px;"></i>
                                                PJ: {{ $periode->penanggung_jawab }}
                                            </div>
                                        </div>

                                            <div class="mb-4">
                                                <div class="d-flex justify-content-between align-items-center mb-1" style="gap: 8px;">
                                                    <span class="small font-weight-bold text-muted">Progres Penilaian</span>
                                                    <span class="small font-weight-bold text-primary tabular-nums">{{ $periode->produk_dinilai }} / {{ $periode->total_produk_lolos }} Produk</span>
                                                </div>
                                                <div class="progress rounded-pill" style="height: 8px;">
                                                    <div class="progress-bar bg-primary rounded-pill" role="progressbar" style="width: {{ $periode->progress_percentage }}%;" aria-valuenow="{{ $periode->progress_percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <div class="text-right mt-1">
                                                    <span class="small text-muted tabular-nums">{{ $periode->progress_percentage }}% Selesai</span>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="{{ route('kurator.penilaian.detail', $periode->id_periode_kurasi) }}" class="btn-institutional btn-institutional--primary w-100">
                                            <span>Lihat Daftar Produk</span>
                                            <i data-lucide="arrow-right" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="bento-card">
                                    <div class="empty-state-box">
                                        <span class="empty-state-icon" aria-hidden="true">
                                            <i data-lucide="calendar"></i>
                                        </span>
                                        <h2 class="empty-state-title">Belum Ada Tugas Kurasi</h2>
                                        <p class="empty-state-desc">
                                            Belum ada periode kurasi yang ditugaskan kepada Anda saat ini.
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
