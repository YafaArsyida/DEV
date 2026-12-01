@extends('template_akuntansi.v_template')
@section('content')

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');

    $totalSaldo = 1284500000;

    $rekening = [
        ['nama' => 'Kas Besar', 'kode' => '1-1001', 'jenis' => 'Kas', 'saldo' => 185000000, 'tone' => 'success', 'icon' => 'ri-safe-2-line'],
        ['nama' => 'Kas Operasional', 'kode' => '1-1002', 'jenis' => 'Kas', 'saldo' => 42500000, 'tone' => 'success', 'icon' => 'ri-wallet-3-line'],
        ['nama' => 'Kas Donasi', 'kode' => '1-1003', 'jenis' => 'Kas', 'saldo' => 27800000, 'tone' => 'info', 'icon' => 'ri-hand-heart-line'],
        ['nama' => 'Bank Operasional Yayasan', 'kode' => '1-1101', 'jenis' => 'Bank', 'saldo' => 862500000, 'tone' => 'primary', 'icon' => 'ri-bank-line'],
        ['nama' => 'Bank PPDB', 'kode' => '1-1102', 'jenis' => 'Bank', 'saldo' => 166700000, 'tone' => 'warning', 'icon' => 'ri-bank-card-line'],
    ];
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('akuntansi.partials.page-title', [
            'title' => 'Ringkasan Saldo',
            'section' => 'Kas & Bank',
            'subtitle' => 'Posisi saldo seluruh kas fisik dan rekening bank yayasan.',
        ])

        @include('akuntansi.partials.demo-notice')

        <div class="row g-3 g-lg-4">
            @include('akuntansi.partials.stat-card', [
                'label' => 'Total Saldo',
                'value' => $rupiah($totalSaldo),
                'hint' => 'Seluruh kas dan bank',
                'icon' => 'ri-wallet-3-line',
                'tone' => 'primary',
            ])
            @include('akuntansi.partials.stat-card', [
                'label' => 'Jumlah Akun',
                'value' => '5 Akun',
                'hint' => '3 bank · 2 kas',
                'icon' => 'ri-account-pin-box-line',
                'tone' => 'info',
            ])
            @include('akuntansi.partials.stat-card', [
                'label' => 'Total Kas Fisik',
                'value' => $rupiah(255300000),
                'hint' => 'Kas besar, operasional, donasi',
                'icon' => 'ri-safe-2-line',
                'tone' => 'success',
            ])
            @include('akuntansi.partials.stat-card', [
                'label' => 'Total Rekening Bank',
                'value' => $rupiah(1029200000),
                'hint' => 'Bank operasional dan PPDB',
                'icon' => 'ri-bank-line',
                'tone' => 'warning',
            ])
        </div>

        <div class="row g-3 g-lg-4 mt-1">
            @foreach ($rekening as $item)
                @php
                    $persen = $totalSaldo > 0 ? round(($item['saldo'] / $totalSaldo) * 100, 1) : 0;
                @endphp
                <div class="col-xl-4 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-3 p-lg-4">
                            <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-md flex-shrink-0">
                                        <div class="avatar-title bg-{{ $item['tone'] }}-subtle text-{{ $item['tone'] }} rounded-3 fs-22">
                                            <i class="{{ $item['icon'] }}"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">{{ $item['nama'] }}</h6>
                                        <small class="text-muted">{{ $item['kode'] }}</small>
                                    </div>
                                </div>
                                <span class="badge bg-{{ $item['tone'] }}-subtle text-{{ $item['tone'] }}">{{ $item['jenis'] }}</span>
                            </div>

                            <p class="text-muted text-uppercase fw-medium fs-12 mb-1">Saldo saat ini</p>
                            <h4 class="fw-semibold mb-3">{{ $rupiah($item['saldo']) }}</h4>

                            <div class="d-flex justify-content-between align-items-center fs-12 text-muted mb-1">
                                <span>Porsi saldo</span>
                                <span>{{ $persen }}%</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-{{ $item['tone'] }}" role="progressbar"
                                    style="width: {{ $persen }}%" aria-valuenow="{{ $persen }}"
                                    aria-valuemin="0" aria-valuemax="100"></div>
                            </div>

                            <a href="{{ route('akuntansi.kas-bank.mutasi') }}"
                                class="btn btn-sm btn-outline-{{ $item['tone'] }} w-100 mt-3">
                                <i class="ri-list-check-2 align-middle me-1"></i> Lihat Mutasi
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</div>
@endsection
