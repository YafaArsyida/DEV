@extends('template_gtk.v_template')
@section('content')

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">
        @include('gtk.partials.page-title', [
            'title' => 'Monitoring Jadwal',
            'section' => 'Penjadwalan',
            'subtitle' => 'Pantau seluruh slot jadwal dalam tampilan tabel maupun kalender.',
        ])

        @include('gtk.partials.demo-notice')

        @livewire('gtk.admin.monitoring')
    </div>
</div>

@endsection
