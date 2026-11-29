@extends('layouts.app')
@section('title', 'Kuliah Pengganti')
@section('content')
@php use App\Support\Times; @endphp
<div class="page-head"><div><h1>Kuliah Pengganti</h1><div class="muted">Menimpa jadwal rutin hanya pada tanggalnya.</div></div>
    <a class="btn btn--primary" href="{{ route('overrides.create') }}">+ Publikasikan Kuliah Pengganti</a></div>
<div class="table-wrap">
<table class="table">
    <tr><th>ID</th><th>Mata kuliah</th><th>Jenis</th><th>Tanggal semula</th><th>Jadwal baru</th><th>Alasan</th><th>Aksi</th></tr>
    @forelse ($overrides as $o)
        <tr>
            <td>{{ $o->id }}</td><td>{{ $o->course->name }}</td>
            <td><x-badge :kind="$o->type === 'cancelled' ? 'ditiadakan' : 'pengganti'" /></td>
            <td>{{ Times::label($o->original_date) }}</td>
            <td>@if ($o->type === 'cancelled') — @else {{ Times::label($o->new_date) }} {{ $o->start_hm }}–{{ $o->end_hm }} · {{ $o->room?->name }} @endif</td>
            <td>{{ $o->reason }}</td>
            <td><div class="row-actions"><a href="{{ route('overrides.edit', $o) }}">Edit</a>
                <form method="POST" action="{{ route('overrides.destroy', $o) }}" onsubmit="return confirm('Hapus pengganti ini?')">@csrf @method('DELETE')<button class="link-danger" type="submit">Hapus</button></form></div></td>
        </tr>
    @empty
        <tr><td colspan="7">Belum ada kuliah pengganti.</td></tr>
    @endforelse
</table>
</div>
@endsection
