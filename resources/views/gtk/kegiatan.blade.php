@extends('template_gtk.v_template')
@section('content')
    <div class="page-content">
        <div class="container-fluid" style="max-width: 100%">
            @include('gtk.partials.page-title', [
                'title' => 'GTK Kegiatan',
                'section' => 'Master & Pengaturan',
                'subtitle' => 'Kelola kegiatan Gelar Tutur Karya berdasarkan tahun ajar.',
            ])

            <div class="row">
                <div class="col-xxl-12">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-3 p-lg-4">
                            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                @livewire('keuangan.parameter.informasi-tahun-ajar', [
                                    'heading' => 'Kegiatan Gelar Tutur Karya',
                                    'showJenjang' => false,
                                ])

                                @livewire('gtk.parameter.tahun-ajar')
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xxl-10">
                    @livewire('gtk.admin.kegiatan.index')
                    @livewire('gtk.admin.kegiatan.create')
                    @livewire('gtk.admin.kegiatan.update')
                    @livewire('gtk.admin.kegiatan.delete')
                    @livewire('gtk.admin.kegiatan.detail')
                </div>
            </div>
        </div>
    </div>
@endsection
