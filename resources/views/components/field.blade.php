@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'options' => null, 'rows' => null, 'hint' => null])
@php
    $error = $errors->first($name);
    $val = old($name, $value);
    $aria = $error ? 'aria-invalid="true" aria-describedby="'.$name.'-m"' : '';
@endphp
<div class="field">
    <label for="{{ $name }}">{{ $label }}@if ($required) *@endif</label>
    @if ($options !== null)
        <select id="{{ $name }}" name="{{ $name }}" {!! $aria !!}>
            @foreach ($options as $k => $text)
                <option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $text }}</option>
            @endforeach
        </select>
    @elseif ($rows)
        <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" {!! $aria !!}>{{ $val }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $val }}" {!! $aria !!}>
    @endif
    @if ($error)
        <div class="error" id="{{ $name }}-m">! {{ $error }}</div>
    @elseif ($hint)
        <div class="hint">{{ $hint }}</div>
    @endif
</div>
