@props(['kind' => 'rutin'])
@php($text = ['pengganti' => '⇄ PENGGANTI', 'ditiadakan' => '✕ DITIADAKAN', 'selesai' => '✓ SELESAI', 'rutin' => 'RUTIN', 'aktif' => 'AKTIF', 'nonaktif' => 'NONAKTIF'][$kind] ?? strtoupper($kind))
<span class="badge badge--{{ $kind }}">{{ $text }}</span>
