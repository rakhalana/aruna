@extends('base.app')

@section('title', 'Masuk Sistem')
@section('class-body', 'auth-body')

@section('content')
<main class="login-page">
    <div class="login-wrapper">
        <div class="login-card">
            <div class="row no-gutters">
                {{-- Sisi Kiri: Identitas Instansi & Ringkasan Sistem --}}
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="login-left login-left--centered">
                        <div class="login-left-content">
                            <div class="auth-brand-row auth-brand-row--centered">
                                <span class="auth-brand-badge" aria-hidden="true">
                                    <img src="{{ asset('assets/images/aruna-mark.svg') }}" alt="">
                                </span>
                                <div>
                                    <div class="auth-brand-org">ARUNA</div>
                                    <div class="auth-brand-sub">Evaluasi UMKM Pangan - Kab. Sidoarjo</div>
                                </div>
                            </div>

                            <h1 class="login-left-title">Evaluasi Kelayakan UMKM Pangan</h1>
                            <p class="login-left-desc">
                                Layanan internal untuk mengelola kriteria penilaian, menentukan bobot prioritas, mengevaluasi mutu produk makanan UMKM bersama kurator, dan menyusun peringkat kelayakan UMKM Pangan menuju pasar retail.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Sisi Kanan: Formulir Masuk --}}
                <div class="col-lg-7">
                    <div class="login-right">
                        <div class="login-form-wrap">
                            {{-- Identitas ringkas pada layar tablet & mobile --}}
                            <div class="auth-mobile-brand d-lg-none">
                                <span class="auth-brand-badge" aria-hidden="true">
                                    <img src="{{ asset('assets/images/aruna-mark.svg') }}" alt="">
                                </span>
                                <div>
                                    <div class="auth-brand-org">ARUNA</div>
                                    <div class="auth-brand-sub">Evaluasi UMKM Pangan - Kab. Sidoarjo</div>
                                </div>
                            </div>

                            <h2 class="auth-heading">Masuk ke Sistem</h2>
                            <p class="auth-subtitle">Gunakan akun Admin Dinas atau Kurator yang terdaftar.</p>

                            @if (session('status'))
                                <div class="alert-institutional alert-institutional--success mb-4" role="status">
                                    <i data-lucide="check-circle" aria-hidden="true"></i>
                                    <span>{{ session('status') }}</span>
                                </div>
                            @endif

                            <form action="{{ route('login') }}" method="POST" data-submit-loading>
                                @csrf

                                <div class="form-group">
                                    <label for="email">Alamat Email</label>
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
                                            value="{{ old('email', request()->cookie('remember_email')) }}"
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

                                <div class="form-group">
                                    <label for="password">Kata Sandi</label>
                                    <div class="input-group auth-input-group @error('password') is-invalid-group @enderror">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" aria-hidden="true">
                                                <i data-lucide="lock"></i>
                                            </span>
                                        </div>
                                        <input
                                            type="password"
                                            name="password"
                                            id="password"
                                            class="form-control"
                                            placeholder="Masukkan kata sandi"
                                            autocomplete="current-password"
                                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                            required
                                        >
                                        <button
                                            class="btn-toggle-password"
                                            type="button"
                                            aria-label="Tampilkan kata sandi"
                                            aria-pressed="false">
                                            <i data-lucide="eye" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div id="password-error" class="auth-field-error" role="alert">
                                            <i data-lucide="alert-circle" class="lucide-sm" aria-hidden="true"></i>
                                            <span>{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>

                                <div class="auth-options-row">
                                    <div class="custom-control custom-checkbox">
                                        <input
                                            type="checkbox"
                                            class="custom-control-input"
                                            id="remember"
                                            name="remember"
                                            {{ request()->cookie('remember_email') ? 'checked' : '' }}
                                        >
                                        <label class="custom-control-label" for="remember">
                                            Ingat saya di perangkat ini
                                        </label>
                                    </div>

                                    <a href="{{ route('password.request') }}" class="forgot-link">Lupa Kata Sandi?</a>
                                </div>

                                <button type="submit" class="btn-login" data-loading-text="Memeriksa akun...">
                                    <span>Masuk ke Dashboard</span>
                                    <i data-lucide="log-in" aria-hidden="true"></i>
                                </button>
                            </form>

                            <div class="auth-demo-section" aria-label="Akses cepat demo">
                                <div class="auth-demo-divider">
                                    <span>Akses cepat demo</span>
                                </div>
                                <div class="auth-demo-actions">
                                    <form action="{{ route('demo.login') }}" method="POST" data-submit-loading>
                                        @csrf
                                        <input type="hidden" name="role" value="admin">
                                        <button type="submit" class="btn-demo-role" data-loading-text="Masuk...">
                                            <i data-lucide="shield" aria-hidden="true"></i>
                                            <span>Admin Dinas</span>
                                        </button>
                                    </form>
                                    <form action="{{ route('demo.login') }}" method="POST" data-submit-loading>
                                        @csrf
                                        <input type="hidden" name="role" value="kurator">
                                        <button type="submit" class="btn-demo-role" data-loading-text="Masuk...">
                                            <i data-lucide="clipboard-check" aria-hidden="true"></i>
                                            <span>Kurator</span>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="login-footer-text">
                                &copy; {{ date('Y') }} ARUNA - Evaluasi UMKM Pangan Kabupaten Sidoarjo
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
