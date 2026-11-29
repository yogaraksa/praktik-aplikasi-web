@extends('layouts.app')
@section('title', $room->exists ? 'Edit Ruang' : 'Tambah Ruang')
@section('content')
<form class="panel narrow" method="POST" novalidate action="{{ $room->exists ? route('rooms.update', $room) : route('rooms.store') }}">
    @csrf @if ($room->exists) @method('PUT') @endif
    <h1>{{ $room->exists ? 'Edit Ruang' : 'Tambah Ruang' }}</h1>
    <x-field name="name" label="Nama ruang" :value="$room->name" required />
    <x-field name="capacity" type="number" label="Kapasitas (orang)" :value="$room->capacity" required />
    <label class="check"><input type="hidden" name="is_available" value="0"><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $room->is_available))> Ruang tersedia dipakai</label>
    <div class="actions"><a class="btn" href="{{ route('rooms.index') }}">Batal</a><button class="btn btn--primary" type="submit">Simpan</button></div>
</form>
@endsection
