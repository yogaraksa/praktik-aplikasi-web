<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kalender') – EduSync</title>
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="topbar">
    <a class="logo" href="{{ route('calendar') }}">EduSync</a>
    <nav aria-label="Navigasi utama">
        {{-- Tamu hanya melihat menu publik. Menu bukan pengamanan: pengamanan ada di route (middleware) dan controller (policy). --}}
        @php
            $menu = [['calendar', 'calendar', 'Kalender'], ['courses.index', 'courses.*', 'Mata Kuliah'], ['rooms.index', 'rooms.*', 'Ruang']];
            if (auth()->check()) {
                $menu = array_merge($menu, [['overrides.index', 'overrides.*', 'Kuliah Pengganti'], ['tasks.index', 'tasks.*', 'Tugas'], ['dashboard', 'dashboard', 'Dashboard']]);
            }
        @endphp
        @foreach ($menu as [$route, $pattern, $label])
            <a class="nav-link" href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    <div class="account">
        @auth
            <a class="pill" href="{{ route('profile.edit') }}">{{ auth()->user()->name }} · {{ auth()->user()->role_label }}</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn" type="submit">Keluar</button></form>
        @else
            <a class="btn" href="{{ route('login') }}">Masuk</a>
            <a class="btn btn--primary" href="{{ route('register') }}">Daftar</a>
        @endauth
    </div>
</header>
<main class="container">
    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif
    @if (session('error'))
        <x-alert type="danger">{{ session('error') }}</x-alert>
    @endif
    @if (session('status'))
        <x-alert type="success">{{ session('status') }}</x-alert>
    @endif
    @if ($errors->any())
        <x-alert type="danger">Periksa kembali isian formulir: ada {{ $errors->count() }} kesalahan.</x-alert>
    @endif
    @yield('content')
</main>
<footer class="footer">EduSync · Pertemuan 6 · login, peran, dan hak akses (Laravel Breeze + middleware + policy)</footer>
</body>
</html>
