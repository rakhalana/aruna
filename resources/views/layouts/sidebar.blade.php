<nav class="sidebar" id="sidebarMenu" aria-label="Menu navigasi utama">
    <div class="sidebar-rail">
        {{-- Kapsul Utama (Floating Obsidian Dock) --}}
        <div class="sidebar-dock sidebar-dock--main">
            {{-- Identitas Brand ARUNA --}}
            <a href="{{ url('/dashboard') }}" class="sidebar-brand" title="ARUNA - Evaluasi UMKM Pangan Sidoarjo">
                @if(file_exists(public_path('assets/images/aruna-lockup-inverse.svg')) && file_exists(public_path('assets/images/aruna-mark-inverse.svg')))
                    <img src="{{ asset('assets/images/aruna-lockup-inverse.svg') }}" alt="ARUNA" class="sidebar-brand-lockup">
                    <img src="{{ asset('assets/images/aruna-mark-inverse.svg') }}" alt="ARUNA" class="sidebar-brand-mark-mini">
                @else
                    <span class="sidebar-brand-fallback-mark" aria-hidden="true">
                        <i data-lucide="compass"></i>
                    </span>
                    <span class="sidebar-brand-copy">
                        <span class="sidebar-brand-title">ARUNA</span>
                    </span>
                @endif
                <span class="sidebar-brand-caption">Evaluasi UMKM Pangan Sidoarjo</span>
            </a>

            {{-- Daftar Menu Navigasi (Full Label + White Active Pill ala Fenco) --}}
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
                            <span class="nav-icon" aria-hidden="true"><i data-lucide="home"></i></span>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>

                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <li class="sidebar-heading" aria-hidden="true">
                            <span class="nav-text">Kurasi</span>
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
                            <span class="nav-text">Pengaturan</span>
                        </li>
                        <li class="nav-item">
                            @php $isKriteria = request()->is('admin/kriteria*'); @endphp
                            <a class="nav-link {{ $isKriteria ? 'active' : '' }}"
                                href="{{ url('/admin/kriteria') }}"
                                title="Kriteria & Parameter"
                                @if($isKriteria) aria-current="page" @endif>
                                <span class="nav-icon" aria-hidden="true"><i data-lucide="sliders-horizontal"></i></span>
                                <span class="nav-text">Kriteria</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            @php $isBobot = request()->is('admin/bobot*'); @endphp
                            <a class="nav-link {{ $isBobot ? 'active' : '' }}"
                                href="{{ url('/admin/bobot') }}"
                                title="Bobot Prioritas Kriteria"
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
                                <span class="nav-text">Pengguna</span>
                            </a>
                        </li>
                    @endif

                    @if(auth()->check() && auth()->user()->role === 'kurator')
                        <li class="sidebar-heading" aria-hidden="true">
                            <span class="nav-text">Kurasi</span>
                        </li>
                        <li class="nav-item">
                            @php $isPenilaian = request()->is('kurator/penilaian*'); @endphp
                            <a class="nav-link {{ $isPenilaian ? 'active' : '' }}"
                                href="{{ url('/kurator/penilaian') }}"
                                title="Proses Kurasi"
                                @if($isPenilaian) aria-current="page" @endif>
                                <span class="nav-icon" aria-hidden="true"><i data-lucide="clipboard-list"></i></span>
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

                    <li class="sidebar-heading" aria-hidden="true">
                        <span class="nav-text">Informasi</span>
                    </li>
                    <li class="nav-item">
                        @php $isTentang = request()->is('tentang-aruna*'); @endphp
                        <a class="nav-link {{ $isTentang ? 'active' : '' }}"
                            href="{{ route('tentang') }}"
                            title="Tentang ARUNA"
                            @if($isTentang) aria-current="page" @endif>
                            <span class="nav-icon" aria-hidden="true"><i data-lucide="info"></i></span>
                            <span class="nav-text">Tentang ARUNA</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Kapsul Utilitas Bawah Terpisah (Floating Bottom Dock ala Fenco) --}}
        <div class="sidebar-dock sidebar-dock--utility">
            <button
                type="button"
                class="sidebar-utility-btn d-none d-lg-flex"
                id="sidebarToggle"
                aria-expanded="true"
                aria-label="Kecilkan menu navigasi"
                title="Kecilkan atau perluas menu">
                <span class="nav-icon" aria-hidden="true">
                    <i data-lucide="panel-left-close" id="toggleIcon"></i>
                </span>
                <span class="toggle-label nav-text">Kecilkan</span>
            </button>

            <button
                type="button"
                class="sidebar-utility-btn d-lg-none"
                id="sidebarClose"
                aria-label="Tutup menu navigasi">
                <span class="nav-icon" aria-hidden="true"><i data-lucide="x"></i></span>
                <span class="nav-text">Tutup Menu</span>
            </button>

            @auth
                <button
                    type="button"
                    class="sidebar-utility-btn sidebar-utility-btn--logout"
                    data-toggle="modal"
                    data-target="#logoutModal"
                    title="Keluar dari sistem"
                    aria-label="Keluar dari sistem">
                    <span class="nav-icon" aria-hidden="true"><i data-lucide="log-out"></i></span>
                    <span class="nav-text">Keluar</span>
                </button>
            @endauth
        </div>
    </div>
</nav>

{{-- Overlay backdrop untuk drawer tablet & mobile --}}
<div class="sidebar-backdrop d-lg-none" id="sidebarBackdrop" aria-hidden="true"></div>
