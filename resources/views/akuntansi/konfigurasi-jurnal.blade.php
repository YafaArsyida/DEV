@extends('template_akuntansi.v_template')
@section('content') 
<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">
        <div class="row">
            <!--end col-->
            <div class="col-xxl-4">
                <div class="sticky-sdie-div">
                    @livewire('akuntansi.kelompok-rekening.index')   
                </div>
                @livewire('akuntansi.kelompok-rekening.create')   
                @livewire('akuntansi.kelompok-rekening.edit')   
                @livewire('akuntansi.kelompok-rekening.delete')   
            </div>
            <div class="col-xxl-8">
                @livewire('akuntansi.rekening.index')   
                @livewire('akuntansi.rekening.create')   
                @livewire('akuntansi.rekening.edit')   
                @livewire('akuntansi.rekening.delete')   
            </div>
        </div>        
    </div>
</div>
@endsection

