@php
    $aksesCepat = [
        ['label' => 'Data Siswa', 'icon' => 'mdi-account-school-outline', 'route' => 'akademik.siswa', 'tone' => 'primary'],
        ['label' => 'Data Guru', 'icon' => 'mdi-account-tie-outline', 'route' => 'akademik.data-guru', 'tone' => 'success'],
        ['label' => 'Data Kelas', 'icon' => 'mdi-home-outline', 'route' => 'akademik.kelas', 'tone' => 'warning'],
        ['label' => 'Penugasan Guru', 'icon' => 'mdi-book-account-outline', 'route' => 'akademik.penugasan-guru', 'tone' => 'info'],
        ['label' => 'Jadwal Mengajar', 'icon' => 'mdi-calendar-clock-outline', 'route' => 'akademik.jadwal-mengajar', 'tone' => 'primary'],
        ['label' => 'Penilaian Akademik', 'icon' => 'mdi-clipboard-text-outline', 'route' => 'akademik.penilaian-akademik', 'tone' => 'danger'],
    ];
@endphp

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
