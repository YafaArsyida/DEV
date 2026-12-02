@php
    $name = $nama ?? 'Pegawai';
    $size = $size ?? 'avatar-sm';
    $tone = $tone ?? 'primary';
    $words = preg_split('/\s+/', trim($name));
    $words = array_filter($words, fn ($word) => $word !== '' && ! str_contains($word, '.'));
    $initials = strtoupper(implode('', array_map(fn ($word) => mb_substr($word, 0, 1), array_slice(array_values($words), 0, 2))));
@endphp

<div class="{{ $size }} flex-shrink-0">
    <div class="avatar-title rounded-circle bg-{{ $tone }}-subtle text-{{ $tone }} fw-semibold">
        {{ $initials ?: 'P' }}
    </div>
</div>
