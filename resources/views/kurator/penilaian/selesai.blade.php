@extends('base.app')

@section('title', 'Kurasi Selesai - ' . $periode->nama_periode)

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('kurator.penilaian.index') }}">Tugas Kurasi</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">{{ $periode->nama_periode }}</li>
@endsection

@section('content')
    <div class="container-fluid p-0">
        <div class="row no-gutters">
            @include('layouts.sidebar')

            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0 dashboard-main">
                @include('layouts.navbar')

                <div class="kurasi-selesai-page">
                    <div class="selesai-card text-center">
                        <div class="p-5">
                            <div class="mb-4">
                                <span class="selesai-icon-wrapper" aria-hidden="true">
                                    <i data-lucide="check" style="width: 36px; height: 36px;"></i>
                                </span>
                            </div>

                            <h1 class="font-weight-bold mb-2" style="font-size: var(--font-size-xl); color: var(--color-ink-primary);">Kurasi Telah Selesai</h1>
                            <p class="mb-4 mx-auto-420" style="font-size: var(--font-size-md); color: var(--color-ink-secondary);">
                                Proses penilaian kurasi untuk periode
                                <strong style="color: var(--color-ink-primary);">{{ $periode->nama_periode }}</strong>
                                telah berhasil diselesaikan dan hasil pemeringkatan siap ditinjau.
                            </p>

                            <div class="d-flex justify-content-center mb-4">
                                <div class="px-5 py-3 rounded-lg stat-card-min" style="background-color: var(--color-surface-subtle); border: 1px solid var(--color-border);">
                                    <div class="h3 font-weight-bold mb-1 tabular-nums" style="color: var(--color-primary);">{{ $totalProduk }}</div>
                                    <span style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">Produk Dinilai</span>
                                </div>
                            </div>

                            <div class="mx-auto-260 d-flex flex-column" style="gap: 10px;">
                                <a href="{{ route('hasil.detail', $periode->id_periode_kurasi) }}" class="btn-institutional btn-institutional--primary w-100">
                                    <i data-lucide="bar-chart-3" aria-hidden="true"></i>
                                    <span>Lihat Hasil Kurasi</span>
                                </a>
                                <a href="{{ route('kurator.penilaian.index') }}" class="btn-institutional btn-institutional--secondary w-100">
                                    <i data-lucide="arrow-left" aria-hidden="true"></i>
                                    <span>Kembali ke Daftar Periode</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection
