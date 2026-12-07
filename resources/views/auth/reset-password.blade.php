@extends('base.app')

@section('title', 'Atur Ulang Kata Sandi')
@section('class-body', 'auth-body')

@section('content')
<main class="login-page">
    <div class="login-wrapper">
        <div class="login-card">
            <div class="row no-gutters">
                {{-- Sisi Kiri: Konteks Atur Ulang Kata Sandi --}}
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

                            <h1 class="login-left-title">Atur Ulang Kata Sandi</h1>
                            <p class="login-left-desc">
                                Buat kata sandi baru untuk memulihkan akses Anda ke portal SPK Kurasi Produk UMKM Kabupaten Sidoarjo.
                            </p>
                        </div>

                        <ul class="auth-pillars">
                            <li>
                                <span class="auth-pillar-icon" aria-hidden="true"><i data-lucide="key-round"></i></span>
                                <span>Minimal 8 karakter dengan kombinasi huruf dan angka</span>
                            </li>
                            <li>
                                <span class="auth-pillar-icon" aria-hidden="true"><i data-lucide="shield-check"></i></span>
                                <span>Setelah disimpan, masuk kembali menggunakan kata sandi baru</span>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Sisi Kanan: Formulir Kata Sandi Baru --}}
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

                            <h2 class="auth-heading">Buat Kata Sandi Baru</h2>
                            <p class="auth-subtitle">Pastikan kata sandi mudah diingat namun aman digunakan.</p>

                            <form action="{{ route('password.update') }}" method="POST" data-submit-loading>
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}">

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
                                            value="{{ old('email', $email) }}"
                                            autocomplete="email"
                                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                            required
                                            readonly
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
                                    <label for="password">Kata Sandi Baru</label>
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
                                            placeholder="Minimal 8 karakter"
                                            autocomplete="new-password"
                                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                            required
                                            autofocus
                                        >
                                        <button
                                            class="btn-toggle-password"
                                            type="button"
                                            aria-label="Tampilkan kata sandi"
                                            aria-pressed="false">
                                            <i data-lucide="eye" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                    <div class="auth-field-help">Minimal 8 karakter, kombinasikan huruf dan angka.</div>
                                    @error('password')
                                        <div id="password-error" class="auth-field-error" role="alert">
                                            <i data-lucide="alert-circle" class="lucide-sm" aria-hidden="true"></i>
                                            <span>{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                                    <div class="input-group auth-input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" aria-hidden="true">
                                                <i data-lucide="check-square"></i>
                                            </span>
                                        </div>
                                        <input
                                            type="password"
                                            name="password_confirmation"
                                            id="password_confirmation"
                                            class="form-control"
                                            placeholder="Ulangi kata sandi baru"
                                            autocomplete="new-password"
                                            required
                                        >
                                        <button
                                            class="btn-toggle-password"
                                            type="button"
                                            aria-label="Tampilkan konfirmasi kata sandi"
                                            aria-pressed="false">
                                            <i data-lucide="eye" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>

                                <button type="submit" class="btn-login mt-2" data-loading-text="Menyimpan kata sandi...">
                                    <span>Simpan Kata Sandi Baru</span>
                                    <i data-lucide="save" aria-hidden="true"></i>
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
