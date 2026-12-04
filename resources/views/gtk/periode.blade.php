@extends('template_gtk.v_template')
@section('content')

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">
        @include('gtk.partials.page-title', [
            'title' => 'Periode Jenjang',
            'section' => 'Master & Pengaturan',
            'subtitle' => 'Atur rentang tanggal kegiatan untuk setiap jenjang. Periode antar jenjang boleh saling tumpang tindih.',
        ])

        @include('gtk.partials.demo-notice')

        @livewire('gtk.admin.periode')
    </div>
</div>

@endsection
