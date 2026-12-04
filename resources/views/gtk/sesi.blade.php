@extends('template_gtk.v_template')
@section('content')

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">
        @include('gtk.partials.page-title', [
            'title' => 'Pengaturan Sesi',
            'section' => 'Master & Pengaturan',
            'subtitle' => 'Kelola pola sesi presentasi yang dapat digunakan oleh beberapa kelas sekaligus.',
        ])

        @include('gtk.partials.demo-notice')

        @livewire('gtk.admin.sesi')
    </div>
</div>

@endsection
