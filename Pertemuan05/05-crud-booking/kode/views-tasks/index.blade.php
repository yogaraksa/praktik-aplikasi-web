@extends('layouts.app')
@section('title', 'Tugas')
@section('content')
@php use App\Support\Times; @endphp
<div class="page-head"><div><h1>Tugas</h1><div class="muted">{{ $tasks->where('is_done', false)->count() }} belum selesai dari {{ $tasks->count() }}</div></div>
    <a class="btn btn--primary" href="{{ route('tasks.create') }}">+ Tambah Tugas</a></div>
<div class="table-wrap">
<table class="table">
    <tr><th>ID</th><th>Tugas</th><th>Mata kuliah</th><th>Tenggat</th><th>Status</th><th>Aksi</th></tr>
    @forelse ($tasks as $t)
        <tr>
            <td>{{ $t->id }}</td><td>{{ $t->title }}@if ($t->note)<br><small class="muted">{{ $t->note }}</small>@endif</td><td>{{ $t->course->name }}</td>
            <td>{{ Times::label($t->due_date) }} {{ $t->due_hm }}</td>
            <td><x-badge :kind="$t->is_done ? 'selesai' : 'rutin'" /></td>
            <td><div class="row-actions"><a href="{{ route('tasks.edit', $t) }}">Edit</a>
                <form method="POST" action="{{ route('tasks.toggle', $t) }}">@csrf @method('PATCH')<button class="link-danger" style="color:var(--color-primary)" type="submit">{{ $t->is_done ? 'Batalkan' : 'Selesai' }}</button></form>
                <form method="POST" action="{{ route('tasks.destroy', $t) }}" onsubmit="return confirm('Hapus tugas ini?')">@csrf @method('DELETE')<button class="link-danger" type="submit">Hapus</button></form></div></td>
        </tr>
    @empty
        <tr><td colspan="6">Belum ada tugas.</td></tr>
    @endforelse
</table>
</div>
@endsection
