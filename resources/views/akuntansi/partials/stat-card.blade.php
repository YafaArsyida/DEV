@php
    $tone = $tone ?? 'primary';
    $col = $col ?? 'col-xl-3 col-md-6';
    $hint = $hint ?? null;
@endphp

<div class="{{ $col }}">
    <div class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body p-3 p-lg-4">
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <p class="text-muted text-uppercase fw-medium fs-12 mb-2">{{ $label }}</p>
                    <h3 class="fw-semibold mb-1">{{ $value }}</h3>
                    @if ($hint)
                        <p class="text-muted mb-0 fs-13">{{ $hint }}</p>
                    @endif
                </div>
                <div class="avatar-sm flex-shrink-0">
                    <div class="avatar-title bg-{{ $tone }}-subtle text-{{ $tone }} rounded-3 fs-20">
                        <i class="{{ $icon }}"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
