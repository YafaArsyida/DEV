@extends('template_gtk.v_template')
@section('content')

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">
        @include('gtk.partials.page-title', [
            'title' => 'Dashboard GTK',
            'subtitle' => 'Ringkasan kegiatan, keterisian jadwal, dan aktivitas Gelar Tutur Karya.',
            'actionLabel' => 'Portal Siswa',
            'actionIcon' => 'ri-user-smile-line',
            'actionHref' => route('gtk.portal.dashboard'),
        ])

        @include('gtk.partials.demo-notice')

        @livewire('gtk.admin.dashboard')
    </div>
</div>

@endsection
