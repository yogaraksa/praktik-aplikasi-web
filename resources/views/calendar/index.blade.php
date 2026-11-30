@extends('layouts.app')
@section('title', 'Kalender')
@section('content')
@php
    use App\Support\Times;
    $first = $days[0]['date']; $last = $days[6]['date'];
@endphp
<div class="page-head">
    <div>
        <h1>{{ $monday->toDateString() === now()->startOfWeek()->toDateString() ? 'Jadwal Pekan Ini' : 'Jadwal Pekan' }}</h1>
        <div class="muted">{{ Times::label($first) }} – {{ Times::label($last) }} {{ $last->year }} · TI-J 2024</div>
    </div>
    <div class="week-nav">
        <a class="btn" href="{{ route('calendar', ['week' => $monday->subWeek()->toDateString()]) }}">‹ Pekan lalu</a>
        <a class="btn" href="{{ route('calendar') }}">Hari ini</a>
        <a class="btn" href="{{ route('calendar', ['week' => $monday->addWeek()->toDateString()]) }}">Pekan depan ›</a>
        @auth<a class="btn btn--primary" href="{{ route('tasks.create') }}">+ Tambah Tugas</a>@endauth
    </div>
</div>
<div class="layout">
    <div>
        @if (collect($days)->every(fn ($d) => $d['items']->isEmpty()))
            <div class="empty">
                <h2>Belum ada jadwal untuk pekan ini</h2>
                <p class="muted">Tambahkan mata kuliah rutin terlebih dahulu.</p>
                @can('manage-class')<a class="btn btn--primary" href="{{ route('courses.create') }}">+ Tambah Mata Kuliah</a>@endcan
            </div>
        @else
            <div class="week">
                @foreach ($days as $day)
                    <section class="day {{ $day['date']->isToday() ? 'is-today' : '' }}">
                        <h3>{{ Times::label($day['date']) }}{{ $day['date']->isToday() ? ' · hari ini' : '' }}</h3>
                        @foreach ($day['items'] as $item)
                            @php($c = $item['course'])
                            @if ($item['kind'] === 'regular')
                                <a class="card" href="{{ route('courses.show', $c) }}"><b>{{ $c->name }}</b><small>{{ $c->start_hm }} · {{ $c->room->name }}</small></a>
                            @elseif ($item['kind'] === 'override')
                                @php($o = $item['override'])
                                <div class="card card--pengganti">
                                    <x-badge kind="pengganti" /><b>{{ $c->name }}</b>
                                    <small>{{ $o->start_hm }} · {{ $o->room->name }}<br>semula {{ Times::label($o->original_date) }} {{ $c->start_hm }} · {{ $c->room->name }}</small>
                                </div>
                            @elseif ($item['kind'] === 'vacated')
                                <div class="card card--unavailable">slot semula (kosong)<br><small>{{ $c->name }}</small></div>
                            @else
                                <div class="card card--pengganti">
                                    <x-badge kind="ditiadakan" /><b>{{ $c->name }}</b><small>{{ $item['override']->reason }}</small>
                                </div>
                            @endif
                        @endforeach
                        @foreach ($day['tasks'] as $t)
                            <div class="caption">Tenggat {{ $t->due_hm }}: {{ $t->title }}{{ $t->is_done ? ' ✓' : '' }}</div>
                        @endforeach
                    </section>
                @endforeach
            </div>
        @endif
    </div>
    <aside class="panel">
        <h2>Tugas Pekan</h2>
        <div class="caption">{{ $tasks->count() }} tugas · {{ $tasks->where('is_done', true)->count() }} selesai</div>
        @guest
            <div class="empty"><a href="{{ route('login') }}">Masuk</a> untuk melihat dan mengelola tugasmu.</div>
        @else
            @forelse ($tasks as $task)
                <x-task-item :task="$task" />
            @empty
                <div class="empty">Belum ada tugas.</div>
            @endforelse
        @endguest
        <p class="caption">Legenda: <x-badge kind="rutin" /> jadwal rutin · <x-badge kind="pengganti" /> kuliah pengganti</p>
    </aside>
</div>
@endsection
