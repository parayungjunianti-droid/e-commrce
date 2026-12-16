@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h1>Masuk</h1>
    <p class="text-secondary-soft">Gunakan akun demo atau akun yang kamu daftarkan sendiri.</p>

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Kata sandi</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex align-items-center justify-content-between mb-3">
            <label class="d-flex align-items-center gap-2" style="font-size: 13.5px">
                <input class="form-check-input mt-0" type="checkbox" name="remember" value="1">
                Ingat saya
            </label>
            <span class="meta">Demo: password</span>
        </div>

        <button type="submit" class="btn btn-primary w-100">Masuk</button>
    </form>

    <p class="auth-alt">Belum punya akun? <a href="{{ route('register') }}">Buat akun</a></p>

    <div class="notice mt-4" style="font-size: 12.5px">
        <span class="mono">admin@sulapa.id</span> — dasbor toko<br>
        <span class="mono">hira@sulapa.id</span> — akun pembeli demo
    </div>
@endsection
