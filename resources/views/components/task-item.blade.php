@props(['task'])
<form method="POST" action="{{ route('tasks.toggle', $task) }}" class="task {{ $task->is_done ? 'is-done' : '' }}">
    @csrf @method('PATCH')
    <input type="checkbox" onchange="this.form.submit()" @checked($task->is_done) aria-label="Selesai: {{ $task->title }}">
    <span><b>{{ $task->title }}</b><small>{{ $task->course->name }} · {{ \App\Support\Times::label($task->due_date) }} {{ $task->due_hm }}</small></span>
    <noscript><button class="btn" type="submit">Simpan</button></noscript>
</form>
