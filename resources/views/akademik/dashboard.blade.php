@extends('template_akademik.v_template')
@section('content')

@php
    $title = "Dashboard Akademik";

    $statistikAkademik = [
        [
            'label' => 'Total Siswa',
            'value' => 428,
            'deskripsi' => 'Siswa aktif',
            'icon' => 'mdi-account-school-outline',
            'tone' => 'primary',
        ],
        [
            'label' => 'Total Guru',
            'value' => 32,
            'deskripsi' => 'Guru terdaftar',
            'icon' => 'mdi-account-tie-outline',
            'tone' => 'success',
        ],
        [
            'label' => 'Total Kelas',
            'value' => 18,
            'deskripsi' => 'Kelas aktif',
            'icon' => 'mdi-home-outline',
            'tone' => 'warning',
        ],
        [
            'label' => 'Mata Pelajaran',
            'value' => 24,
            'deskripsi' => 'Mata pelajaran aktif',
            'icon' => 'mdi-book-open-outline',
            'tone' => 'info',
        ],
    ];

    $distribusiJenjang = collect([
        ['label' => 'SD', 'value' => 260],
        ['label' => 'SMP', 'value' => 108],
        ['label' => 'SMA', 'value' => 60],
    ]);

    $komposisiGuru = collect([
        ['label' => 'Guru Tetap', 'value' => 24, 'tone' => 'success', 'color' => '#0ab39c'],
        ['label' => 'Guru Tidak Tetap', 'value' => 8, 'tone' => 'warning', 'color' => '#f7b84b'],
    ]);

    $informasiPembelajaran = [
        [
            'judul' => 'Penugasan Guru',
            'icon' => 'mdi-book-account-outline',
            'tone' => 'primary',
            'total' => 42,
            'utama_label' => 'Sudah terjadwal',
            'utama_value' => 36,
            'persen' => 86,
            'bar' => 'success',
            'rincian' => [
                ['label' => 'Terjadwal', 'value' => 36, 'tone' => 'success'],
                ['label' => 'Belum terjadwal', 'value' => 6, 'tone' => 'warning'],
            ],
        ],
        [
            'judul' => 'Wali Kelas',
            'icon' => 'mdi-account-star-outline',
            'tone' => 'success',
            'total' => 18,
            'utama_label' => 'Sudah memiliki wali kelas',
            'utama_value' => 16,
            'persen' => 89,
            'bar' => 'success',
            'rincian' => [
                ['label' => 'Sudah memiliki', 'value' => 16, 'tone' => 'success'],
                ['label' => 'Belum memiliki', 'value' => 2, 'tone' => 'warning'],
            ],
        ],
    ];

    $ekstrakurikuler = [
        'total_kegiatan' => 8,
        'peserta_aktif' => 156,
    ];

    $ringkasanAkademik = [
        [
            'label' => 'Siswa sudah ditempatkan',
            'value' => '428',
            'icon' => 'mdi-account-check-outline',
            'tone' => 'success',
        ],
        [
            'label' => 'Siswa belum ditempatkan',
            'value' => '0',
            'icon' => 'mdi-account-clock-outline',
            'tone' => 'secondary',
        ],
        [
            'label' => 'Jadwal mengajar tersedia',
            'value' => '36',
            'icon' => 'mdi-calendar-check-outline',
            'tone' => 'primary',
        ],
        [
            'label' => 'Mata pelajaran dengan penugasan',
            'value' => '22 / 24',
            'icon' => 'mdi-book-check-outline',
            'tone' => 'info',
            'persen' => 92,
        ],
    ];

    $aksesCepat = [
        ['label' => 'Data Siswa', 'icon' => 'mdi-account-school-outline', 'route' => 'akademik.siswa', 'tone' => 'primary'],
        ['label' => 'Data Guru', 'icon' => 'mdi-account-tie-outline', 'route' => 'akademik.data-guru', 'tone' => 'success'],
        ['label' => 'Data Kelas', 'icon' => 'mdi-home-outline', 'route' => 'akademik.kelas', 'tone' => 'warning'],
        ['label' => 'Penugasan Guru', 'icon' => 'mdi-book-account-outline', 'route' => 'akademik.penugasan-guru', 'tone' => 'info'],
        ['label' => 'Jadwal Mengajar', 'icon' => 'mdi-calendar-clock-outline', 'route' => 'akademik.jadwal-mengajar', 'tone' => 'primary'],
        ['label' => 'Penilaian Akademik', 'icon' => 'mdi-clipboard-text-outline', 'route' => 'akademik.penilaian-akademik', 'tone' => 'danger'],
    ];
@endphp

@push('info-page')
    <div class="page-title-right">
        <ol class="breadcrumb m-0">
            <li class="breadcrumb-item"><a href="javascript: void(0);">Akademik</a></li>
            <li class="breadcrumb-item active">{{ $title }}</li>
        </ol>
    </div>
@endpush

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">
        <div class="row">
            <div class="col-xxl-12">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-3 p-lg-4">
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                            @livewire('keuangan.parameter.informasi-tahun-ajar', ['heading' => 'Dashboard Akademik'])

                            {{-- PARAMETER --}}
                            <div>
                                @livewire('keuangan.parameter.jenjang-tahun-ajar')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- B. ACADEMIC STATISTICS --}}
        <div class="row g-3 g-lg-4">
            @foreach ($statistikAkademik as $item)
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-3 p-lg-4">
                            <div class="d-flex align-items-start justify-content-between gap-3">
                                <div>
                                    <p class="text-muted text-uppercase fw-medium fs-12 mb-2">{{ $item['label'] }}</p>
                                    <h2 class="fw-semibold mb-1">{{ number_format($item['value']) }}</h2>
                                    <p class="text-muted mb-0 fs-13">{{ $item['deskripsi'] }}</p>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <div class="avatar-title bg-{{ $item['tone'] }}-subtle text-{{ $item['tone'] }} rounded-3 fs-20">
                                        <i class="mdi {{ $item['icon'] }}"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- C. ACADEMIC OVERVIEW --}}
        <div class="d-flex align-items-center justify-content-between mt-4 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Ikhtisar Akademik</h5>
                <p class="text-muted mb-0 fs-13">Distribusi siswa dan komposisi guru pada periode berjalan.</p>
            </div>
        </div>

        <div class="row g-3 g-lg-4">
            {{-- Distribusi Siswa per Jenjang --}}
            <div class="col-xl-7">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                    <i class="mdi mdi-chart-bar"></i>
                                </div>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Distribusi Siswa per Jenjang</h5>
                                <small class="text-muted">Jumlah siswa aktif berdasarkan jenjang pendidikan.</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="chart-distribusi-siswa"></div>
                    </div>
                </div>
            </div>

            {{-- Komposisi Guru --}}
            <div class="col-xl-5">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-success-subtle text-success rounded-circle fs-20">
                                    <i class="mdi mdi-account-multiple-outline"></i>
                                </div>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Komposisi Guru</h5>
                                <small class="text-muted">Perbandingan status kepegawaian guru.</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="chart-komposisi-guru"></div>
                        <div class="d-flex flex-wrap justify-content-center gap-3 mt-2">
                            @foreach ($komposisiGuru as $item)
                                <div class="d-flex align-items-center fs-13">
                                    <span class="d-inline-block rounded-circle me-2" style="width: 8px; height: 8px; background-color: {{ $item['color'] }};"></span>
                                    <span class="text-muted me-1">{{ $item['label'] }}</span>
                                    <span class="fw-semibold">{{ $item['value'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- D. INFORMASI PEMBELAJARAN --}}
        <div class="d-flex align-items-center justify-content-between mt-4 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Informasi Pembelajaran</h5>
                <p class="text-muted mb-0 fs-13">Status penugasan dan kegiatan pembelajaran.</p>
            </div>
        </div>

        <div class="row g-3 g-lg-4">
            @foreach ($informasiPembelajaran as $info)
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-3 p-lg-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-sm flex-shrink-0">
                                        <div class="avatar-title bg-{{ $info['tone'] }}-subtle text-{{ $info['tone'] }} rounded-circle fs-20">
                                            <i class="mdi {{ $info['icon'] }}"></i>
                                        </div>
                                    </div>
                                    <h6 class="fw-bold mb-0">{{ $info['judul'] }}</h6>
                                </div>
                                <span class="badge bg-light text-body border fs-12">{{ $info['total'] }} total</span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted fs-13">{{ $info['utama_label'] }}</span>
                                <span class="fw-semibold fs-13">{{ $info['utama_value'] }} <span class="text-muted fw-normal">/ {{ $info['total'] }}</span></span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-{{ $info['bar'] }}" role="progressbar"
                                    style="width: {{ $info['persen'] }}%"
                                    aria-valuenow="{{ $info['persen'] }}"
                                    aria-valuemin="0" aria-valuemax="100"></div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-3 fs-13">
                                @foreach ($info['rincian'] as $rincian)
                                    <span class="text-{{ $rincian['tone'] }}">
                                        <i class="mdi mdi-circle fs-10 align-middle me-1"></i>{{ $rincian['label'] }}: <span class="fw-semibold">{{ $rincian['value'] }}</span>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Ekstrakurikuler --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-3 p-lg-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-sm flex-shrink-0">
                                    <div class="avatar-title bg-info-subtle text-info rounded-circle fs-20">
                                        <i class="mdi mdi-run"></i>
                                    </div>
                                </div>
                                <h6 class="fw-bold mb-0">Ekstrakurikuler</h6>
                            </div>
                            <span class="badge bg-light text-body border fs-12">{{ $ekstrakurikuler['total_kegiatan'] }} kegiatan</span>
                        </div>

                        <div class="row g-2 text-center">
                            <div class="col-6">
                                <div class="border rounded-3 py-3 bg-light-subtle">
                                    <h4 class="fw-semibold mb-1">{{ $ekstrakurikuler['total_kegiatan'] }}</h4>
                                    <p class="text-muted mb-0 fs-12">Total kegiatan</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded-3 py-3 bg-light-subtle">
                                    <h4 class="fw-semibold mb-1">{{ $ekstrakurikuler['peserta_aktif'] }}</h4>
                                    <p class="text-muted mb-0 fs-12">Peserta aktif</p>
                                </div>
                            </div>
                        </div>

                        <p class="text-muted fs-12 mb-0 mt-3">
                            <i class="mdi mdi-information-outline me-1"></i>
                            Kegiatan ekstrakurikuler berjalan pada semester berjalan.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- E. RINGKASAN AKADEMIK --}}
        <div class="d-flex align-items-center justify-content-between mt-4 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Ringkasan Akademik</h5>
                <p class="text-muted mb-0 fs-13">Status penempatan siswa dan kesiapan pembelajaran.</p>
            </div>
        </div>

        <div class="row g-3 g-lg-4">
            @foreach ($ringkasanAkademik as $item)
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-3 p-lg-4">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="avatar-sm flex-shrink-0">
                                    <div class="avatar-title bg-{{ $item['tone'] }}-subtle text-{{ $item['tone'] }} rounded-circle fs-20">
                                        <i class="mdi {{ $item['icon'] }}"></i>
                                    </div>
                                </div>
                                <p class="text-muted mb-0 fs-13">{{ $item['label'] }}</p>
                            </div>

                            <h3 class="fw-semibold mb-0">{{ $item['value'] }}</h3>

                            @isset($item['persen'])
                                <div class="progress mt-3" style="height: 6px;">
                                    <div class="progress-bar bg-{{ $item['tone'] }}" role="progressbar"
                                        style="width: {{ $item['persen'] }}%"
                                        aria-valuenow="{{ $item['persen'] }}"
                                        aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <p class="text-muted fs-12 mb-0 mt-2">{{ $item['persen'] }}% mata pelajaran memiliki penugasan.</p>
                            @endisset
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- F. QUICK ACCESS --}}
        <div class="d-flex align-items-center justify-content-between mt-4 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Akses Cepat</h5>
                <p class="text-muted mb-0 fs-13">Pintasan menuju halaman pengelolaan akademik.</p>
            </div>
        </div>

        <div class="row g-3 g-lg-4 mb-2">
            @foreach ($aksesCepat as $akses)
                <div class="col-xl-2 col-md-4 col-6">
                    <a href="{{ route($akses['route']) }}"
                        class="card border-0 shadow-sm rounded-4 h-100 text-reset text-decoration-none card-animate">
                        <div class="card-body p-3 text-center">
                            <div class="avatar-sm mx-auto mb-2">
                                <div class="avatar-title bg-{{ $akses['tone'] }}-subtle text-{{ $akses['tone'] }} rounded-3 fs-20">
                                    <i class="mdi {{ $akses['icon'] }}"></i>
                                </div>
                            </div>
                            <h6 class="fw-semibold mb-0 fs-13">{{ $akses['label'] }}</h6>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

    </div>
</div>

<link href="{{ asset('assets/libs/apexcharts/apexcharts.css') }}" rel="stylesheet" type="text/css" />
<script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof ApexCharts === 'undefined') {
            return;
        }

        var distribusiEl = document.querySelector('#chart-distribusi-siswa');
        if (distribusiEl) {
            new ApexCharts(distribusiEl, {
                series: [{
                    name: 'Jumlah Siswa',
                    data: @json($distribusiJenjang->pluck('value'))
                }],
                chart: {
                    type: 'bar',
                    height: 240,
                    toolbar: { show: false },
                    fontFamily: 'inherit'
                },
                plotOptions: {
                    bar: {
                        horizontal: true,
                        distributed: true,
                        borderRadius: 6,
                        barHeight: '50%'
                    }
                },
                colors: ['#405189', '#299cdb', '#0ab39c'],
                dataLabels: {
                    enabled: true,
                    style: { fontSize: '12px', fontWeight: 600, colors: ['#ffffff'] }
                },
                xaxis: {
                    categories: @json($distribusiJenjang->pluck('label')),
                    labels: {
                        style: { colors: '#878a99', fontSize: '12px' }
                    }
                },
                yaxis: {
                    labels: {
                        style: { colors: '#495057', fontSize: '12px', fontWeight: 600 }
                    }
                },
                grid: {
                    borderColor: '#eff2f7',
                    strokeDashArray: 4
                },
                legend: { show: false },
                tooltip: {
                    y: { formatter: function (value) { return value + ' siswa'; } }
                }
            }).render();
        }

        var komposisiEl = document.querySelector('#chart-komposisi-guru');
        if (komposisiEl) {
            new ApexCharts(komposisiEl, {
                series: @json($komposisiGuru->pluck('value')),
                labels: @json($komposisiGuru->pluck('label')),
                chart: {
                    type: 'donut',
                    height: 240,
                    fontFamily: 'inherit'
                },
                colors: @json($komposisiGuru->pluck('color')),
                dataLabels: { enabled: false },
                stroke: { width: 2, colors: ['#ffffff'] },
                legend: { show: false },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '68%',
                            labels: {
                                show: true,
                                name: {
                                    show: true,
                                    fontSize: '13px',
                                    color: '#878a99',
                                    offsetY: -4
                                },
                                value: {
                                    show: true,
                                    fontSize: '24px',
                                    fontWeight: 600,
                                    color: '#212529',
                                    offsetY: 4
                                },
                                total: {
                                    show: true,
                                    label: 'Total Guru',
                                    fontSize: '13px',
                                    color: '#878a99',
                                    formatter: function () {
                                        return '{{ $komposisiGuru->sum('value') }}';
                                    }
                                }
                            }
                        }
                    }
                }
            }).render();
        }
    });
</script>
@endsection
