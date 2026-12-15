@php
    [$cls, $label] = match ($req->status) {
        'accepted' => ['bg-success text-white', 'Acceptée'],
        'declined' => ['bg-danger text-white', 'Refusée'],
        default => ['bg-orange text-white', 'En attente'],
    };
@endphp
<span class="status-pill {{ $cls }}">{{ $label }}</span>
