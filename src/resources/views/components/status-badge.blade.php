@props(['status'])

@php
    // Menerima enum ServiceStatus / ClaimStatus, atau string nilainya.
    // Label selalu ditampilkan: status tidak pernah dibedakan warna saja (DESIGN.md).
    $value = $status instanceof BackedEnum ? $status->value : (string) $status;
    $label = $status instanceof App\Enums\ServiceStatus || $status instanceof App\Enums\ClaimStatus
        ? $status->label()
        : ucfirst(str_replace('_', ' ', $value));

    $pair = match ($value) {
        'waiting' => 'bg-status-waiting-bg text-status-waiting-fg',
        'progress' => 'bg-status-progress-bg text-status-progress-fg',
        'on_hold' => 'bg-status-on-hold-bg text-status-on-hold-fg',
        'done' => 'bg-status-done-bg text-status-done-fg',
        'picked' => 'bg-status-picked-bg text-status-picked-fg',
        'menunggu' => 'bg-status-pending-bg text-status-pending-fg',
        'disetujui' => 'bg-status-approved-bg text-status-approved-fg',
        'ditolak' => 'bg-status-rejected-bg text-status-rejected-fg',
        default => 'bg-status-waiting-bg text-status-waiting-fg',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {$pair}"]) }}>{{ $label }}</span>
