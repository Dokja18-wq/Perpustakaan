@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <h1>Profil Saya</h1>

    <style>
        .profil-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 24px; max-width: 480px; margin-bottom: 32px; }
        .profil-box p { margin: 8px 0; }
        .profil-box span.label { font-weight: bold; display: inline-block; width: 100px; color: #374151; }
        .badge { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 13px; font-weight: bold; }
        .badge-admin { background: #dbeafe; color: #1d4ed8; }
        .badge-petugas { background: #d1fae5; color: #065f46; }
        .form-group { margin-top: 16px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 4px; }
        .form-group input { width: 100%; max-width: 360px; padding: 8px; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 4px; }
        .error { color: #b91c1c; font-size: 14px; margin-top: 4px; }
        .section-title { font-size: 18px; font-weight: bold; margin-top: 32px; margin-bottom: 8px; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; }
    </style>

    {{-- Info Profil --}}
    <div class="profil-box">
        <p><span class="label">Nama</span>: {{ $user->name }}</p>
        <p><span class="label">Email</span>: {{ $user->email }}</p>
        <p>
            <span class="label">Role</span>:
            <span class="badge {{ $user->role === 'admin' ? 'badge-admin' : 'badge-petugas' }}">
                {{ ucfirst($user->role) }}
            </span>
        </p>
    </div>

    {{-- Form Ganti Password --}}
    <div class="section-title">Ganti Password</div>

    <form action="{{ route('profil.updatePassword') }}" method="POST" style="max-width: 360px;">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="password_lama">Password Lama</label>
            <input type="password" name="password_lama" id="password_lama">
            @error('password_lama')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password Baru</label>
            <input type="password" name="password" id="password">
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" id="password_confirmation">
        </div>

        <button type="submit" class="btn" style="margin-top: 20px;">Simpan Password Baru</button>
    </form>
@endsection
