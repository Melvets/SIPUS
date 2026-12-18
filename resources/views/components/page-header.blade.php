<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">{{ $title }}</h5>
        @isset($subtitle)<div class="text-muted small">{{ $subtitle }}</div>@endisset
    </div>
    {{ $slot }}
</div>
