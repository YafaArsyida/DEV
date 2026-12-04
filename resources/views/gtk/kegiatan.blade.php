@extends('template_gtk.v_template')
@section('content')

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">
        @include('gtk.partials.page-title', [
            'title' => 'Master Kegiatan',
            'section' => 'Master & Pengaturan',
            'subtitle' => 'Kelola kegiatan Gelar Tutur Karya beserta periode pemilihan dan perubahan jadwal.',
        ])

        @include('gtk.partials.demo-notice')

        @livewire('gtk.admin.kegiatan')
    </div>
</div>

@endsection
