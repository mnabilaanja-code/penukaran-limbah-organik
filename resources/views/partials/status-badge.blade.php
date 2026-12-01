@php
    $badgeClass = match ($status) {
        'approved', 'completed' => 'bg-green-100 text-green-800',
        'rejected' => 'bg-red-100 text-red-800',
        default => 'bg-yellow-100 text-yellow-800',
    };

    $label = match ($status) {
        'pending' => 'Pending',
        'approved' => 'Approved',
        'completed' => 'Completed',
        'rejected' => 'Rejected',
        default => ucfirst((string) $status),
    };
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badgeClass }}">
    {{ $label }}
</span>
