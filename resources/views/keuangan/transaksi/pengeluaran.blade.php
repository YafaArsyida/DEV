@extends(request()->routeIs('akuntansi.*') ? 'template_akuntansi.v_template' : 'template_keuangan.v_template')
@section('content')
<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-3 p-lg-4">
                        <div class="d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-4">
                            @livewire('keuangan.parameter.informasi-tahun-ajar', [
                                'heading' => 'Transaksi Jurnal Pengeluaran',
                                'showTahunAjar' => false,
                            ])

                            <div class="flex-shrink-0">
                                @livewire('keuangan.parameter.jenjang')   
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xxl-4">
                <div class="sticky-side-div">
                    @livewire('keuangan.transaksi-pengeluaran.input-transaksi')
                </div><!-- end card -->
            </div>
            <!--end col-->
            <div class="col-xxl-8">
                @livewire('keuangan.transaksi-pengeluaran.data-transaksi')
                @livewire('keuangan.transaksi-pengeluaran.detail')
                @livewire('keuangan.transaksi-pengeluaran.edit')
                @livewire('keuangan.transaksi-pengeluaran.delete')
            </div>
        </div>
    </div><!-- container-fluid -->
</div><!-- End Page-content -->
@endsection
