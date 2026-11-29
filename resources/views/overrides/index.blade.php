@extends('layouts.app')
@section('title', 'Kuliah Pengganti')
@section('content')
@php use App\Support\Times; @endphp
<div class="page-head"><div><h1>Kuliah Pengganti</h1><div class="muted">Usulan mahasiswa menunggu persetujuan PJ Kelas; hanya yang disetujui mengubah kalender.</div></div>
    <a class="btn btn--primary" href="{{ route('overrides.create') }}">{{ auth()->user()->isPjKelas() ? '+ Publikasikan Kuliah Pengganti' : '+ Usulkan Kuliah Pengganti' }}</a></div>
<div class="table-wrap">
<table class="table">
    <tr><th>ID</th><th>Mata kuliah</th><th>Pengusul</th><th>Jenis</th><th>Tanggal semula</th><th>Jadwal baru</th><th>Alasan</th><th>Status</th><th>Aksi</th></tr>
    @forelse ($overrides as $o)
        <tr>
            <td>{{ $o->id }}</td><td>{{ $o->course->name }}</td><td>{{ $o->user?->name ?? '—' }}</td>
            <td><x-badge :kind="$o->type === 'cancelled' ? 'ditiadakan' : 'pengganti'" /></td>
            <td>{{ Times::label($o->original_date) }}</td>
            <td>@if ($o->type === 'cancelled') — @else {{ Times::label($o->new_date) }} {{ $o->start_hm }}–{{ $o->end_hm }} · {{ $o->room?->name }} @endif</td>
            <td>{{ $o->reason }}</td>
            <td><x-badge :kind="['pending' => 'menunggu', 'approved' => 'disetujui', 'rejected' => 'ditolak'][$o->status]" /></td>
            <td><div class="row-actions">
                @can('review', $o)
                    <form method="POST" action="{{ route('overrides.approve', $o) }}">@csrf @method('PATCH')<button class="link-ok" type="submit">Setujui</button></form>
                    <form method="POST" action="{{ route('overrides.reject', $o) }}">@csrf @method('PATCH')<button class="link-danger" type="submit">Tolak</button></form>
                @endcan
                @can('update', $o)<a href="{{ route('overrides.edit', $o) }}">Edit</a>@endcan
                @can('delete', $o)
                    <form method="POST" action="{{ route('overrides.destroy', $o) }}" onsubmit="return confirm('Hapus pengganti ini?')">@csrf @method('DELETE')<button class="link-danger" type="submit">Hapus</button></form>
                @endcan
            </div></td>
        </tr>
    @empty
        <tr><td colspan="9">Belum ada kuliah pengganti.</td></tr>
    @endforelse
</table>
</div>
@endsection
