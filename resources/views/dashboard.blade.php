@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="page-head"><div><h1>Halo, {{ $user->name }}</h1><div class="muted">Peran: <b>{{ $user->role_label }}</b></div></div></div>
<div class="stats">
    <div class="panel"><div class="muted">{{ $user->isPjKelas() ? 'Semua usulan pengganti' : 'Usulan pengganti saya' }}</div><div class="stat">{{ $overrideTotal }}</div></div>
    <div class="panel"><div class="muted">Menunggu persetujuan</div><div class="stat">{{ $overridePending }}</div></div>
    <div class="panel"><div class="muted">Tugas belum selesai</div><div class="stat">{{ $taskOpen }} <small class="muted">/ {{ $taskTotal }}</small></div></div>
</div>
@if ($user->isPjKelas())
    <h2 style="margin-top:var(--sp-5)">Menunggu keputusanmu</h2>
    <div class="table-wrap"><table class="table">
        <tr><th>Mata kuliah</th><th>Pengusul</th><th>Tanggal baru</th><th>Alasan</th><th>Aksi</th></tr>
        @forelse ($waiting as $o)
            <tr>
                <td>{{ $o->course->name }}</td><td>{{ $o->user?->name ?? '—' }}</td>
                <td>{{ $o->type === 'cancelled' ? 'Ditiadakan' : \App\Support\Times::label($o->new_date).' '.$o->start_hm.'–'.$o->end_hm }}</td>
                <td>{{ $o->reason }}</td>
                <td><div class="row-actions">
                    <form method="POST" action="{{ route('overrides.approve', $o) }}">@csrf @method('PATCH')<button class="btn btn--primary" type="submit">Setujui</button></form>
                    <form method="POST" action="{{ route('overrides.reject', $o) }}">@csrf @method('PATCH')<button class="btn" type="submit">Tolak</button></form>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada usulan yang menunggu.</td></tr>
        @endforelse
    </table></div>
@else
    <p style="margin-top:var(--sp-4)"><a class="btn btn--primary" href="{{ route('overrides.create') }}">+ Usulkan Kuliah Pengganti</a> <a class="btn" href="{{ route('tasks.create') }}">+ Tambah Tugas</a></p>
@endif
@endsection
