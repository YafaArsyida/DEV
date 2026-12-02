@php
    $section = $section ?? null;
    $subtitle = $subtitle ?? null;
@endphp

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-1">{{ $title }}</h4>
                @if ($subtitle)
                    <p class="text-muted mb-0 fs-13">{{ $subtitle }}</p>
                @endif
            </div>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('kepegawaian.dashboard') }}">Kepegawaian</a>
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
