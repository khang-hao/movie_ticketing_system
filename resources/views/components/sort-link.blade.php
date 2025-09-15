{{-- Author: Ng Khang Hao --}}
@props([
    'field',
    'label',
    'routeName',
    'alignment' => 'start',
    'width' => '33%',
    'style',
])

@php
    $currentType = request('sort_type');
    $currentSort = request('sort');
    $isActive = $currentType === $field;
    $newSort = ($isActive && $currentSort === 'asc') ? 'desc' : 'asc';
    $icon = $isActive ? 'bi-caret-' . ($currentSort === 'asc' ? 'up' : 'down') . '-fill' : 'bi-arrow-down-up text-muted';
    $url = route($routeName, array_merge(request()->all(), [
        'sort_type' => $field,
        'sort' => $newSort
    ]));
@endphp

<th style="width: {{ $width }};" class="text-{{ $alignment }}">
    <a href="{{ $url }}"
       class="d-flex justify-content-{{ $alignment }} align-items-center gap-1 text-decoration-none text-dark fw-semibold {{ $style ?? '' }}">
        {{ $label }}
        <i class="bi {{ $icon }}"></i>
    </a>
</th>
