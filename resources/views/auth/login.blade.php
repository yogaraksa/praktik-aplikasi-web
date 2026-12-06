@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<form class="panel narrow" method="POST" action="{{ route('login') }}" novalidate>
    @csrf
    <h1>Masuk</h1>
    <p class="muted">Masuk untuk mengajukan kuliah pengganti dan mengelola tugasmu.</p>
    <x-field name="email" type="email" label="Email" required />
    <x-field name="password" type="password" label="Password" required />
    <label><input type="checkbox" name="remember"> Ingat saya</label>
    <div class="actions"><a class="btn" href="{{ route('register') }}">Belum punya akun? Daftar</a><button class="btn btn--primary" type="submit">Masuk</button></div>
    @unless (app()->isProduction())
    <p class="hint">Akun uji: <code>pj@edusync.test</code> (PJ Kelas) atau <code>mahasiswa@edusync.test</code>, password <code>password</code>.</p>
    @endunless
</form>
@endsection
