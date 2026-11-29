@extends('template_ppdb.v_template')

@section('content')
<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">
        {{-- Informasi periode SPMB --}}
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-3 p-lg-4">
                        <div class="d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-4">

                            {{-- INFORMASI PERIODE --}}
                            @livewire('p-p-d-b.admin.dashboard.informasi-periode')

                            {{-- PARAMETER JENJANG DAN PERIODE --}}
                            <div class="flex-shrink-0">
                                @livewire('p-p-d-b.parameter.jenjang-periode')
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Statistik jadwal kegiatan --}}
        <div class="row">
            <div class="col-xxl-12">
                @livewire('p-p-d-b.jadwal-kegiatan.statistik')
            </div>
        </div>

        {{-- Tabel jadwal kegiatan --}}
        <div class="row mt-4">
            <div class="col-xxl-12">
                @livewire('p-p-d-b.jadwal-kegiatan.index')
                @livewire('p-p-d-b.jadwal-kegiatan.create')
                @livewire('p-p-d-b.jadwal-kegiatan.edit')
                @livewire('p-p-d-b.jadwal-kegiatan.delete')
            </div>
        </div>
    </div>
</div>
@endsection
