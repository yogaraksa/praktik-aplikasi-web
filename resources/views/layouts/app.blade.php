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
        @foreach ([['calendar', 'calendar', 'Kalender'], ['courses.index', 'courses.*', 'Mata Kuliah'], ['rooms.index', 'rooms.*', 'Ruang'], ['overrides.index', 'overrides.*', 'Kuliah Pengganti'], ['tasks.index', 'tasks.*', 'Tugas']] as [$route, $pattern, $label])
            <a class="nav-link" href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    <span class="pill">TI-J 2024</span>
</header>
<main class="container">
    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif
    @if (session('error'))
        <x-alert type="danger">{{ session('error') }}</x-alert>
    @endif
    @if ($errors->any())
        <x-alert type="danger">Periksa kembali isian formulir: ada {{ $errors->count() }} kesalahan.</x-alert>
    @endif
    @yield('content')
</main>
<footer class="footer">EduSync · Pertemuan 5 · data dari basis data (Laravel + Eloquent)</footer>
</body>
</html>
