@extends('layouts.app')
@section('title', 'Profil')
@section('content')
<div class="narrow stack">
    <form class="panel" method="POST" action="{{ route('profile.update') }}" novalidate>
        @csrf @method('PATCH')
        <h1>Profil</h1>
        <x-field name="name" label="Nama" :value="auth()->user()->name" required />
        <x-field name="email" type="email" label="Email" :value="auth()->user()->email" required />
        <p class="hint">Peran: {{ auth()->user()->role_label }} (tidak bisa diubah dari sini).</p>
        <div class="actions"><button class="btn btn--primary" type="submit">Simpan</button></div>
    </form>
    <form class="panel" method="POST" action="{{ route('password.update') }}" novalidate>
        @csrf @method('PUT')
        <h2>Ganti password</h2>
        <x-field name="current_password" type="password" label="Password saat ini" required />
        <x-field name="password" type="password" label="Password baru" required />
        <x-field name="password_confirmation" type="password" label="Ulangi password baru" required />
        <div class="actions"><button class="btn btn--primary" type="submit">Ganti password</button></div>
    </form>
    <form class="panel" method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Hapus akunmu? Tindakan ini tidak bisa dibatalkan.')" novalidate>
        @csrf @method('DELETE')
        <h2>Hapus akun</h2>
        <x-field name="password" type="password" label="Konfirmasi dengan password" required />
        <div class="actions"><button class="btn" type="submit" style="color:var(--color-danger)">Hapus akun</button></div>
    </form>
</div>
@endsection
