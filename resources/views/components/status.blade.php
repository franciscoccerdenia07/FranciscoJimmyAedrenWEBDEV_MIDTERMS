@props(['status'])

@php
    $label = $status->display_name ?? 'No status';
    $badgeClass = strtolower($label) === 'active' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle';
@endphp

<span class="badge rounded-pill {{ $badgeClass }} px-2 py-1 fw-medium">
    {{ $label }}
</span>