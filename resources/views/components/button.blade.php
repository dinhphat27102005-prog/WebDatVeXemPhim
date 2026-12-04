@props(['variant' => 'primary', 'type' => 'submit'])

@php
    // Cài đặt CSS cho từng loại nút
    $styles = [
        'primary' => 'background: #2563EB; color: white; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer;',
        'danger'  => 'background: #DC2626; color: white; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer;'
    ];
    $style = $styles[$variant] ?? $styles['primary'];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['style' => $style]) }}>
    {{ $slot }}
</button>