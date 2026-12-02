@extends('template_kepegawaian.v_template')
@section('content')

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');
    $statusClass = fn ($status) => match ($status) {
        'Sudah Diproses', 'Dibayarkan' => 'success',
        'Belum Diproses' => 'danger',
        default => 'secondary',
    };
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Proses Penggajian',
            'section' => 'Penggajian',
            'subtitle' => 'Simulasi perhitungan dan pemrosesan gaji pegawai untuk periode terpilih.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Proses penggajian pada halaman ini hanya simulasi. Tombol hitung dan tandai diproses tidak membuat transaksi keuangan atau pembayaran.',
        ])

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3 p-lg-4">
                <form method="GET" action="{{ route('kepegawaian.penggajian.proses') }}" class="d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-play-circle-line"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Periode Penggajian</h6>
                            <p class="text-muted fs-13 mb-0">Pilih bulan dan tahun penggajian yang akan diproses.</p>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap align-items-end gap-2">
                        <select name="periode" class="form-select" style="min-width: 190px;">
                            @foreach ($periodes as $item)
                                <option value="{{ $item['kode'] }}" {{ $item['kode'] === $periode ? 'selected' : '' }}>{{ $item['label'] }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="ri-filter-3-line align-middle me-1"></i> Tampilkan
                        </button>
                        <button type="button" class="btn btn-primary" onclick="hitungGaji()">
                            <i class="ri-calculator-line align-middle me-1"></i> Hitung Gaji
                        </button>
                        <button type="button" class="btn btn-soft-info" data-bs-toggle="modal" data-bs-target="#previewPenggajianModal">
                            <i class="ri-eye-line align-middle me-1"></i> Preview Penggajian
                        </button>
                        <button type="button" class="btn btn-success" onclick="tandaiDiproses()">
                            <i class="ri-check-double-line align-middle me-1"></i> Tandai Sudah Diproses
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Jumlah Pegawai',
                'value' => $summary['jumlah_pegawai'] . ' Orang',
                'hint' => $summary['sudah_diproses'] . ' sudah, ' . $summary['belum_diproses'] . ' belum',
                'icon' => 'ri-team-line',
                'tone' => 'primary',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Gaji Pokok',
                'value' => $rupiah($summary['gaji_pokok']),
                'hint' => 'Periode ' . $periodeLabel,
                'icon' => 'ri-money-dollar-circle-line',
                'tone' => 'info',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Tunjangan',
                'value' => $rupiah($summary['total_tunjangan']),
                'hint' => 'Seluruh tunjangan',
                'icon' => 'ri-add-circle-line',
                'tone' => 'success',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Potongan',
                'value' => $rupiah($summary['total_potongan']),
                'hint' => 'BPJS dan potongan lain',
                'icon' => 'ri-subtract-line',
                'tone' => 'danger',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Gaji Bersih',
                'value' => $rupiah($summary['gaji_bersih']),
                'hint' => 'Bruto - potongan',
                'icon' => 'ri-wallet-3-line',
                'tone' => 'warning',
                'col' => 'col-xl-3 col-md-6',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-3">
                <div>
                    <h6 class="fw-bold mb-1">Rincian Penggajian per Pegawai</h6>
                    <small class="text-muted">Perhitungan konsisten dengan pengaturan gaji dan slip gaji.</small>
                </div>
                <div class="d-flex flex-wrap gap-3">
                    <span class="badge bg-success-subtle text-success" id="badgeSudah">Sudah diproses: {{ $summary['sudah_diproses'] }}</span>
                    <span class="badge bg-danger-subtle text-danger" id="badgeBelum">Belum diproses: {{ $summary['belum_diproses'] }}</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tabelPenggajian">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 56px;">No.</th>
                                <th>Nama Pegawai</th>
                                <th>Jabatan</th>
                                <th class="text-end">Gaji Pokok</th>
                                <th class="text-end">Tunjangan</th>
                                <th class="text-end">Potongan</th>
                                <th class="text-end">Gaji Bruto</th>
                                <th class="text-end">Gaji Bersih</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                <tr class="payroll-row"
                                    data-gapok="{{ $row['gaji_pokok'] }}"
                                    data-tunjangan="{{ $row['total_tunjangan'] }}"
                                    data-potongan="{{ $row['total_potongan'] }}"
                                    data-bruto="{{ $row['gaji_bruto'] }}"
                                    data-bersih="{{ $row['gaji_bersih'] }}">
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @include('kepegawaian.partials.avatar', ['nama' => $row['pegawai'], 'tone' => 'primary'])
                                            <div>
                                                <span class="fw-semibold fs-13 d-block">{{ $row['pegawai'] }}</span>
                                                <small class="text-muted">{{ $row['nip'] }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fs-13 d-block">{{ $row['jabatan'] }}</span>
                                        <small class="text-muted">{{ $row['unit_kerja'] }}</small>
                                    </td>
                                    <td class="text-end fs-13">{{ $rupiah($row['gaji_pokok']) }}</td>
                                    <td class="text-end fs-13 text-success">{{ $rupiah($row['total_tunjangan']) }}</td>
                                    <td class="text-end fs-13 text-danger">{{ $rupiah($row['total_potongan']) }}</td>
                                    <td class="text-end fs-13">{{ $rupiah($row['gaji_bruto']) }}</td>
                                    <td class="text-end fs-13 fw-semibold">{{ $rupiah($row['gaji_bersih']) }}</td>
                                    <td>
                                        <span class="badge status-cell bg-{{ $statusClass($row['status_proses']) }}-subtle text-{{ $statusClass($row['status_proses']) }}"
                                            data-status="{{ $row['status_proses'] }}">{{ $row['status_proses'] }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th class="text-end" id="footGapok">{{ $rupiah($summary['gaji_pokok']) }}</th>
                                <th class="text-end" id="footTunjangan">{{ $rupiah($summary['total_tunjangan']) }}</th>
                                <th class="text-end" id="footPotongan">{{ $rupiah($summary['total_potongan']) }}</th>
                                <th class="text-end" id="footBruto">{{ $rupiah($summary['gaji_bruto']) }}</th>
                                <th class="text-end" id="footBersih">{{ $rupiah($summary['gaji_bersih']) }}</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="previewPenggajianModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary-subtle border-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-file-list-3-line"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="modal-title mb-1">Preview Penggajian</h5>
                        <p class="mb-0 fs-13 text-muted">Periode {{ $periodeLabel }} &bull; {{ $summary['jumlah_pegawai'] }} pegawai</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">No.</th>
                                <th>Pegawai</th>
                                <th>Jabatan</th>
                                <th class="text-end">Gaji Bruto</th>
                                <th class="text-end">Potongan</th>
                                <th class="text-end">Gaji Bersih</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                <tr>
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="fw-semibold fs-13 d-block">{{ $row['pegawai'] }}</span>
                                        <small class="text-muted">{{ $row['nip'] }}</small>
                                    </td>
                                    <td class="fs-13">{{ $row['jabatan'] }}</td>
                                    <td class="text-end fs-13">{{ $rupiah($row['gaji_bruto']) }}</td>
                                    <td class="text-end fs-13 text-danger">{{ $rupiah($row['total_potongan']) }}</td>
                                    <td class="text-end fs-13 fw-semibold text-success">{{ $rupiah($row['gaji_bersih']) }}</td>
                                    <td>@include('kepegawaian.partials.status-badge', ['status' => $row['status_proses']])</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th class="text-end">{{ $rupiah($summary['gaji_bruto']) }}</th>
                                <th class="text-end">{{ $rupiah($summary['total_potongan']) }}</th>
                                <th class="text-end">{{ $rupiah($summary['gaji_bersih']) }}</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="printPreview()">
                    <i class="ri-printer-line align-middle me-1"></i> Cetak Preview
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function formatRupiah(value) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(value));
    }

    function recalculatePayroll() {
        var rows = document.querySelectorAll('.payroll-row');
        var totals = { gapok: 0, tunjangan: 0, potongan: 0, bruto: 0, bersih: 0 };

        rows.forEach(function (row) {
            totals.gapok += Number(row.dataset.gapok || 0);
            totals.tunjangan += Number(row.dataset.tunjangan || 0);
            totals.potongan += Number(row.dataset.potongan || 0);
            totals.bruto += Number(row.dataset.bruto || 0);
            totals.bersih += Number(row.dataset.bersih || 0);
        });

        var map = {
            footGapok: totals.gapok,
            footTunjangan: totals.tunjangan,
            footPotongan: totals.potongan,
            footBruto: totals.bruto,
            footBersih: totals.bersih
        };

        Object.keys(map).forEach(function (id) {
            var element = document.getElementById(id);
            if (element) {
                element.textContent = formatRupiah(map[id]);
            }
        });

        return totals;
    }

    function hitungGaji() {
        var totals = recalculatePayroll();

        if (totals.bruto - totals.potongan !== totals.bersih) {
            kepegawaianDemoNotif('Perhitungan belum konsisten. Periksa kembali data komponen gaji.');
            return;
        }

        if (typeof alertify !== 'undefined') {
            alertify.set('notifier', 'position', 'bottom-right');
            alertify.success('Simulasi hitung gaji selesai. Total gaji bersih ' + formatRupiah(totals.bersih) + '.');
        } else {
            window.alert('Simulasi hitung gaji selesai. Total gaji bersih ' + formatRupiah(totals.bersih) + '.');
        }
    }

    function tandaiDiproses() {
        var changed = 0;
        var remaining = 0;

        document.querySelectorAll('.payroll-row .status-cell').forEach(function (badge) {
            if (badge.dataset.status === 'Belum Diproses') {
                badge.dataset.status = 'Sudah Diproses';
                badge.textContent = 'Sudah Diproses';
                badge.className = 'badge status-cell bg-success-subtle text-success';
                changed++;
            }

            if (badge.dataset.status === 'Belum Diproses') {
                remaining++;
            }
        });

        var sudah = document.querySelectorAll('.payroll-row .status-cell[data-status="Sudah Diproses"], .payroll-row .status-cell[data-status="Dibayarkan"]').length;
        var badgeSudah = document.getElementById('badgeSudah');
        var badgeBelum = document.getElementById('badgeBelum');

        if (badgeSudah) {
            badgeSudah.textContent = 'Sudah diproses: ' + sudah;
        }

        if (badgeBelum) {
            badgeBelum.textContent = 'Belum diproses: ' + remaining;
        }

        kepegawaianDemoNotif(changed > 0
            ? changed + ' pegawai ditandai sudah diproses (simulasi).'
            : 'Seluruh pegawai sudah ditandai diproses.');
    }

    function printPreview() {
        var modal = document.getElementById('previewPenggajianModal');
        var content = modal.querySelector('.modal-content').cloneNode(true);
        var printWindow = window.open('', '_blank', 'width=900,height=700');

        if (!printWindow) {
            kepegawaianDemoNotif('Izinkan pop-up untuk mencetak preview penggajian.');
            return;
        }

        content.querySelectorAll('.modal-footer, .btn-close').forEach(function (element) {
            element.remove();
        });

        printWindow.document.write('<html><head><title>Preview Penggajian</title>' +
            '<link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">' +
            '<style>body{padding:24px;font-family:Arial,sans-serif}.modal-content{border:0!important;box-shadow:none!important}</style>' +
            '</head><body>' + content.outerHTML + '</body></html>');
        printWindow.document.close();
        printWindow.focus();
        setTimeout(function () { printWindow.print(); }, 400);
    }

    document.addEventListener('DOMContentLoaded', recalculatePayroll);
</script>
@endsection
