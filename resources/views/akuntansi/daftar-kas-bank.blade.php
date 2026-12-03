@extends('template_akuntansi.v_template')
@section('content')

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('akuntansi.partials.page-title', [
            'title' => 'Daftar Kas & Bank',
            'section' => 'Kas & Bank',
            'subtitle' => 'Pengelolaan akun kas fisik dan rekening bank beserta akun COA masing-masing.',
        ])

        @livewire('akuntansi.kas-bank.index')

        @livewire('akuntansi.kas-bank.create')
        @livewire('akuntansi.kas-bank.edit')
        @livewire('akuntansi.kas-bank.delete')
        @livewire('akuntansi.kas-bank.detail')

    </div>
</div>

@endsection
