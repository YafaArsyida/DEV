@php
    $section = $section ?? null;
    $subtitle = $subtitle ?? null;
    $actionLabel = $actionLabel ?? null;
    $actionIcon = $actionIcon ?? 'ri-arrow-right-line';
    $actionHref = $actionHref ?? null;
@endphp

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between gap-2">
            <div>
                <h4 class="mb-1">{{ $title }}</h4>
                @if ($subtitle)
                    <p class="text-muted mb-0 fs-13">{{ $subtitle }}</p>
                @endif
            </div>

            <div class="page-title-right d-flex align-items-center gap-2">
                @if ($actionHref && $actionLabel)
                    <a href="{{ $actionHref }}" class="btn btn-sm btn-soft-primary rounded-pill px-3">
                        <i class="{{ $actionIcon }} me-1"></i>{{ $actionLabel }}
                    </a>
                @endif

                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('gtk.dashboard') }}">Gelar Tutur Karya</a>
                    </li>
                    @if ($section)
                        <li class="breadcrumb-item">{{ $section }}</li>
                    @endif
                    <li class="breadcrumb-item active">{{ $title }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>
