@extends('layouts.app')
@php($verb = auth()->user()->isPjKelas() ? 'Publikasikan' : 'Ajukan Usulan')
@section('title', $override->exists ? 'Edit Kuliah Pengganti' : $verb.' Kuliah Pengganti')
@section('content')
<form class="panel narrow" method="POST" novalidate action="{{ $override->exists ? route('overrides.update', $override) : route('overrides.store') }}">
    @csrf @if ($override->exists) @method('PUT') @endif
    <h1>{{ $override->exists ? 'Edit Kuliah Pengganti' : $verb.' Kuliah Pengganti' }}</h1>
    @unless (auth()->user()->isPjKelas())<p class="hint">Usulanmu berstatus <b>Menunggu</b> sampai PJ Kelas menyetujuinya.</p>@endunless
    <x-field name="course_id" label="Mata kuliah" :options="['' => '— pilih —'] + $courses->all()" :value="$override->course_id" required />
    <x-field name="type" label="Jenis" :options="\App\Models\ScheduleOverride::TYPES" :value="$override->type" required />
    <x-field name="original_date" type="date" label="Tanggal semula (hari kuliah rutin)" :value="$override->original_date?->toDateString()" required hint="Tanggal pertemuan rutin yang diganti." />
    <div class="row2">
        <x-field name="new_date" type="date" label="Tanggal baru" :value="$override->new_date?->toDateString()" />
        <x-field name="room_id" label="Ruang baru" :options="['' => '— pilih —'] + $rooms" :value="$override->room_id" />
    </div>
    <div class="row2">
        <x-field name="start_time" type="time" label="Jam mulai" :value="$override->start_hm" />
        <x-field name="end_time" type="time" label="Jam selesai" :value="$override->end_hm" />
    </div>
    <p class="hint">Untuk "Kelas ditiadakan", kolom jadwal baru boleh dikosongkan.</p>
    <x-field name="reason" label="Alasan (tampil ke mahasiswa)" :value="$override->reason" :rows="3" required />
    <div class="actions"><a class="btn" href="{{ route('overrides.index') }}">Batal</a><button class="btn btn--primary" type="submit">{{ $override->exists ? 'Simpan' : $verb }}</button></div>
</form>
@endsection
