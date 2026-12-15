@foreach (['success' => 'circle-check', 'warning' => 'triangle-exclamation', 'error' => 'circle-exclamation'] as $type => $icon)
    @if (session($type))
        <div class="alert alert-{{ $type === 'error' ? 'danger' : $type }} d-flex align-items-center">
            <i class="fa-solid fa-{{ $icon }} mr-2"></i>{{ session($type) }}
        </div>
    @endif
@endforeach
@if ($errors->any())
    <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation mr-2"></i>{{ $errors->first() }}</div>
@endif
