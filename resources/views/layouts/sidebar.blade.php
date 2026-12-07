<nav class="sidebar" id="sidebarMenu" aria-label="Menu navigasi utama">
    <div class="sidebar-sticky">
        {{-- Identitas Sistem --}}
        <a href="{{ url('/dashboard') }}" class="sidebar-brand" title="ARUNA - SPK Kurasi Produk UMKM Kabupaten Sidoarjo">
            <span class="sidebar-brand-mark" aria-hidden="true">
                <img src="{{ asset('assets/images/aruna-mark.svg') }}" alt="" class="sidebar-brand-img">
            </span>
            <span class="sidebar-brand-copy">
                <span class="sidebar-brand-title">ARUNA</span>
                <span class="sidebar-brand-subtitle">Kurasi UMKM Sidoarjo</span>
            </span>
        </a>

        {{-- Daftar Navigasi --}}
        <div class="sidebar-nav-scroll">
            <ul class="nav flex-column nav-list">
                <li class="sidebar-heading" aria-hidden="true">
                    <span class="nav-text">Utama</span>
                </li>
                <li class="nav-item">
                    @php $isDashboard = request()->is('dashboard*') || request()->is('/'); @endphp
                    <a class="nav-link {{ $isDashboard ? 'active' : '' }}"
                        href="{{ url('/dashboard') }}"
                        title="Dashboard"
                        @if($isDashboard) aria-current="page" @endif>
                        <span class="nav-icon" aria-hidden="true"><i data-lucide="layout-dashboard"></i></span>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>

                @if(auth()->check() && auth()->user()->role === 'admin')
                    <li class="sidebar-heading" aria-hidden="true">
                        <span class="nav-text">Manajemen Kurasi</span>
                    </li>
                    <li class="nav-item">
                        @php $isProduk = request()->is('admin/produk*'); @endphp
                        <a class="nav-link {{ $isProduk ? 'active' : '' }}"
                            href="{{ url('/admin/produk') }}"
                            title="Data Produk"
                            @if($isProduk) aria-current="page" @endif>
                            <span class="nav-icon" aria-hidden="true"><i data-lucide="package"></i></span>
                            <span class="nav-text">Data Produk</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        @php $isKurasi = request()->is('admin/kurasi*'); @endphp
                        <a class="nav-link {{ $isKurasi ? 'active' : '' }}"
                            href="{{ url('/admin/kurasi') }}"
                            title="Periode Kurasi"
                            @if($isKurasi) aria-current="page" @endif>
                            <span class="nav-icon" aria-hidden="true"><i data-lucide="calendar"></i></span>
                            <span class="nav-text">Periode Kurasi</span>
                        </a>
                    </li>

                    <li class="sidebar-heading" aria-hidden="true">
                        <span class="nav-text">Pengaturan SPK</span>
                    </li>
                    <li class="nav-item">
                        @php $isKriteria = request()->is('admin/kriteria*'); @endphp
                        <a class="nav-link {{ $isKriteria ? 'active' : '' }}"
                            href="{{ url('/admin/kriteria') }}"
                            title="Kriteria & Parameter"
                            @if($isKriteria) aria-current="page" @endif>
                            <span class="nav-icon" aria-hidden="true"><i data-lucide="list-checks"></i></span>
                            <span class="nav-text">Kriteria & Parameter</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        @php $isBobot = request()->is('admin/bobot*'); @endphp
                        <a class="nav-link {{ $isBobot ? 'active' : '' }}"
                            href="{{ url('/admin/bobot') }}"
                            title="Bobot Kriteria"
                            @if($isBobot) aria-current="page" @endif>
                            <span class="nav-icon" aria-hidden="true"><i data-lucide="scale"></i></span>
                            <span class="nav-text">Bobot Kriteria</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        @php $isUser = request()->is('admin/user*'); @endphp
                        <a class="nav-link {{ $isUser ? 'active' : '' }}"
                            href="{{ url('/admin/user') }}"
                            title="Kelola Pengguna"
                            @if($isUser) aria-current="page" @endif>
                            <span class="nav-icon" aria-hidden="true"><i data-lucide="users"></i></span>
                            <span class="nav-text">Kelola Pengguna</span>
                        </a>
                    </li>
                @endif

                @if(auth()->check() && auth()->user()->role === 'kurator')
                    <li class="sidebar-heading" aria-hidden="true">
                        <span class="nav-text">Tugas Kurator</span>
                    </li>
                    <li class="nav-item">
                        @php $isPenilaian = request()->is('kurator/penilaian*'); @endphp
                        <a class="nav-link {{ $isPenilaian ? 'active' : '' }}"
                            href="{{ url('/kurator/penilaian') }}"
                            title="Proses Kurasi"
                            @if($isPenilaian) aria-current="page" @endif>
                            <span class="nav-icon" aria-hidden="true"><i data-lucide="clipboard-pen"></i></span>
                            <span class="nav-text">Proses Kurasi</span>
                        </a>
                    </li>
                @endif

                <li class="sidebar-heading" aria-hidden="true">
                    <span class="nav-text">Laporan</span>
                </li>
                <li class="nav-item">
                    @php $isHasil = request()->is('hasil-kurasi*'); @endphp
                    <a class="nav-link {{ $isHasil ? 'active' : '' }}"
                        href="{{ url('/hasil-kurasi') }}"
                        title="Hasil Kurasi"
                        @if($isHasil) aria-current="page" @endif>
                        <span class="nav-icon" aria-hidden="true"><i data-lucide="bar-chart-3"></i></span>
                        <span class="nav-text">Hasil Kurasi</span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Tombol Minimize (Desktop >= 992px) --}}
        <div class="sidebar-footer d-none d-lg-block">
            <button
                type="button"
                class="sidebar-action-btn"
                id="sidebarToggle"
                aria-expanded="true"
                aria-label="Kecilkan menu navigasi">
                <i data-lucide="panel-left-close" id="toggleIcon" aria-hidden="true"></i>
                <span class="toggle-label nav-text">Kecilkan Menu</span>
            </button>
        </div>

        {{-- Tombol Tutup Drawer (Tablet & Mobile < 992px) --}}
        <div class="sidebar-footer d-lg-none">
            <button
                type="button"
                class="sidebar-action-btn"
                id="sidebarClose"
                aria-label="Tutup menu navigasi">
                <i data-lucide="x" aria-hidden="true"></i>
                <span>Tutup Menu</span>
            </button>
        </div>
    </div>
</nav>

{{-- Overlay backdrop untuk drawer tablet & mobile --}}
<div class="sidebar-backdrop d-lg-none" id="sidebarBackdrop" aria-hidden="true"></div>
