@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<form class="panel narrow" method="POST" action="{{ route('register') }}" novalidate>
    @csrf
    <h1>Daftar Akun</h1>
    <p class="muted">Akun baru otomatis berperan Mahasiswa. Peran PJ Kelas hanya diberikan lewat basis data.</p>
    <x-field name="name" label="Nama lengkap" required />
    <x-field name="email" type="email" label="Email" required />
    <x-field name="password" type="password" label="Password" required hint="Minimal 8 karakter." />
    <x-field name="password_confirmation" type="password" label="Ulangi password" required />
    <div class="actions"><a class="btn" href="{{ route('login') }}">Sudah punya akun? Masuk</a><button class="btn btn--primary" type="submit">Daftar</button></div>
</form>
@endsection
