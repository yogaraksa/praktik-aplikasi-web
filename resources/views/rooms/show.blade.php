@extends('layouts.app')
@section('title', $room->name)
@section('content')
@php use App\Support\Times; @endphp
<div class="narrow panel">
    <h1>{{ $room->name }}</h1> <x-badge :kind="$room->is_available ? 'aktif' : 'nonaktif'" />
    <dl style="margin:var(--sp-4) 0 0">
        <div class="kv"><dt>ID</dt><dd>{{ $room->id }}</dd></div>
        <div class="kv"><dt>Kapasitas</dt><dd>{{ $room->capacity }} orang</dd></div>
        <div class="kv"><dt>Jadwal rutin</dt><dd>@forelse ($room->courses as $c) {{ $c->name }} ({{ $c->day_name }} {{ $c->start_hm }}–{{ $c->end_hm }})<br> @empty — @endforelse</dd></div>
        <div class="kv"><dt>Pengganti</dt><dd>@forelse ($room->overrides as $o) {{ $o->course->name }} ({{ Times::label($o->new_date) }} {{ $o->start_hm }}–{{ $o->end_hm }})<br> @empty — @endforelse</dd></div>
    </dl>
    <div class="actions"><a class="btn" href="{{ route('rooms.index') }}">Kembali</a>@can('manage-class')<a class="btn btn--primary" href="{{ route('rooms.edit', $room) }}">Edit</a>@endcan</div>
</div>
@endsection
