@extends('base.app')

@section('title', 'Lupa Kata Sandi')
@section('class-body', 'auth-body')

@section('content')
<main class="login-page">
    <div class="login-wrapper">
        <div class="login-card">
            <div class="row no-gutters">
                {{-- Sisi Kiri: Konteks Pemulihan Akun --}}
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="login-left">
                        <div>
                            <div class="auth-brand-row">
                                <span class="auth-brand-badge" aria-hidden="true">
                                    @if(file_exists(public_path('assets/images/logo.png')))
                                        <img src="{{ asset('assets/images/logo.png') }}" alt="">
                                    @else
                                        <i data-lucide="shield-check"></i>
                                    @endif
                                </span>
                                <div>
                                    <div class="auth-brand-org">Kurasi Produk UMKM</div>
                                    <div class="auth-brand-sub">Kabupaten Sidoarjo</div>
                                </div>
                            </div>

                            <h1 class="login-left-title">Pemulihan Akses Akun</h1>
                            <p class="login-left-desc">
                                Masukkan alamat email yang terdaftar pada sistem. Tautan pengaturan ulang kata sandi akan dikirim ke kotak masuk email Anda.
                            </p>
                        </div>

                        <ul class="auth-pillars">
                            <li>
                                <span class="auth-pillar-icon" aria-hidden="true"><i data-lucide="mail-check"></i></span>
                                <span>Tautan reset dikirim hanya ke email terdaftar</span>
                            </li>
                            <li>
                                <span class="auth-pillar-icon" aria-hidden="true"><i data-lucide="lock"></i></span>
                                <span>Token berlaku terbatas demi keamanan akun</span>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Sisi Kanan: Formulir Permintaan Reset --}}
                <div class="col-lg-7">
                    <div class="login-right">
                        <div class="login-form-wrap">
                            <div class="auth-mobile-brand d-lg-none">
                                <span class="auth-brand-badge" aria-hidden="true">
                                    @if(file_exists(public_path('assets/images/logo.png')))
                                        <img src="{{ asset('assets/images/logo.png') }}" alt="">
                                    @else
                                        <i data-lucide="shield-check"></i>
                                    @endif
                                </span>
                                <div>
                                    <div class="auth-brand-org">SPK Kurasi Produk UMKM</div>
                                    <div class="auth-brand-sub">Kabupaten Sidoarjo</div>
                                </div>
                            </div>

                            <a href="{{ route('login') }}" class="auth-back-link">
                                <i data-lucide="arrow-left" aria-hidden="true"></i>
                                <span>Kembali ke Halaman Masuk</span>
                            </a>

                            <h2 class="auth-heading">Lupa Kata Sandi?</h2>
                            <p class="auth-subtitle">Kami akan mengirimkan tautan pengaturan ulang ke email Anda.</p>

                            @if (session('status'))
                                <div class="alert-institutional alert-institutional--success mb-4" role="status">
                                    <i data-lucide="check-circle" aria-hidden="true"></i>
                                    <span>{{ session('status') }}</span>
                                </div>
                            @endif

                            <form action="{{ route('password.email') }}" method="POST" data-submit-loading>
                                @csrf

                                <div class="form-group">
                                    <label for="email">Alamat Email Terdaftar</label>
                                    <div class="input-group auth-input-group @error('email') is-invalid-group @enderror">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" aria-hidden="true">
                                                <i data-lucide="mail"></i>
                                            </span>
                                        </div>
                                        <input
                                            type="email"
                                            name="email"
                                            id="email"
                                            class="form-control"
                                            value="{{ old('email') }}"
                                            placeholder="nama@instansi.go.id"
                                            autocomplete="email"
                                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                            required
                                            autofocus
                                        >
                                    </div>
                                    @error('email')
                                        <div id="email-error" class="auth-field-error" role="alert">
                                            <i data-lucide="alert-circle" class="lucide-sm" aria-hidden="true"></i>
                                            <span>{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn-login mt-2" data-loading-text="Mengirim tautan...">
                                    <span>Kirim Tautan Reset Kata Sandi</span>
                                    <i data-lucide="send" aria-hidden="true"></i>
                                </button>
                            </form>

                            <div class="login-footer-text">
                                &copy; {{ date('Y') }} SPK Kurasi Produk UMKM Kabupaten Sidoarjo
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
