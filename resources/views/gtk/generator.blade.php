@extends('template_gtk.v_template')
@section('content')

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">
        @include('gtk.partials.page-title', [
            'title' => 'Generator Slot',
            'section' => 'Penjadwalan',
            'subtitle' => 'Buat slot massal dari kombinasi tanggal, kelas, dan sesi tanpa input satu per satu.',
        ])

        @include('gtk.partials.demo-notice', [
            'message' => 'Generator membuat slot dari kombinasi Tanggal × Kelas × Sesi. Slot yang sudah memiliki pemesanan tidak akan dihapus atau diubah saat generate ulang.',
        ])

        @livewire('gtk.admin.generator')
    </div>
</div>

@endsection
