@extends('template_gtk.v_template')
@section('content')

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">
        @include('gtk.partials.page-title', [
            'title' => 'Data Pemesanan',
            'section' => 'Pemesanan',
            'subtitle' => 'Telusuri pemesanan siswa, bantu perubahan jadwal, dan batalkan pemesanan bila diperlukan.',
        ])

        @include('gtk.partials.demo-notice')

        @livewire('gtk.admin.pemesanan')
    </div>
</div>

@endsection
