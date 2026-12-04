@extends('template_gtk.v_template')
@section('content')

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">
        @include('gtk.partials.page-title', [
            'title' => 'Riwayat Aktivitas',
            'section' => 'Pemesanan',
            'subtitle' => 'Jejak audit pemilihan, perubahan, pembatalan, dan penonaktifan slot.',
        ])

        @include('gtk.partials.demo-notice')

        @livewire('gtk.admin.riwayat')
    </div>
</div>

@endsection
