@props(['type' => 'success'])
<div class="alert alert--{{ $type }}" role="{{ $type === 'success' ? 'status' : 'alert' }}">{{ $slot }}</div>
