@extends('template_gtk.v_public')

@section('title', 'Gelar Tutur Karya | ' . config('app.name'))

@section('content')
    <section class="gtk-hero">
        <div class="gtk-public-shell gtk-hero-inner">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="gtk-eyebrow">
                        <i class="ri-mic-line"></i>
                        Tahun Ajaran {{ $tahunAjaran }}
                    </span>
                    <h1>Selamat Datang di<br class="d-none d-sm-block"> Gelar Tutur Karya</h1>
                    <p class="lead">
                        Silakan temukan data siswa untuk memilih jadwal pertemuan dan penyampaian hasil
                        perkembangan belajar bersama guru.
                    </p>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        @foreach ($jenjang as $item)
                            <span class="badge bg-white text-dark border rounded-pill px-3 py-2 shadow-sm">
                                <i class="{{ $item['icon'] ?? 'ri-school-line' }} me-1 text-primary"></i>
                                {{ $item['nama'] }}
                            </span>
                        @endforeach
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                            {{ $stats['sudah_memilih'] ?? 0 }} dari {{ $stats['total_siswa'] ?? 0 }} siswa sudah memilih
                        </span>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="gtk-hero-art">
                        <div class="gtk-hero-art-stack">
                            <div class="gtk-hero-blob"></div>
                            <div class="gtk-hero-icon">
                                <i class="ri-presentation-line"></i>
                            </div>
                            <div class="gtk-float-chip chip-a">
                                <i class="ri-calendar-check-line"></i> Pilih jadwal
                            </div>
                            <div class="gtk-float-chip chip-b">
                                <i class="ri-parent-line"></i> Bersama orang tua
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-3" id="pencarian">
        <div class="gtk-public-shell">
            <div class="gtk-search-card p-3 p-md-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                    <div>
                        <h2 class="gtk-section-title mb-1">Temukan Data Siswa</h2>
                        <p class="gtk-section-text mb-0">
                            Pilih jenjang atau kelas, lalu cari berdasarkan nama atau NIS siswa.
                        </p>
                    </div>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 align-self-start">
                        <i class="ri-shield-check-line me-1"></i> Akses publik aman
                    </span>
                </div>

                @livewire('gtk.public.student-search')
            </div>
        </div>
    </section>

    <section class="gtk-section" id="informasi">
        <div class="gtk-public-shell">
            <div class="text-center mb-4">
                <h2 class="gtk-section-title">Tentang Kegiatan</h2>
                <p class="gtk-section-text mb-0">
                    Panduan singkat sebelum orang tua memilih jadwal pertemuan.
                </p>
            </div>

            <div class="row g-3 g-lg-4">
                <div class="col-md-4">
                    <div class="gtk-info-card p-4">
                        <div class="gtk-info-icon mb-3">
                            <i class="ri-flag-line"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Tujuan Kegiatan</h3>
                        <p class="gtk-section-text mb-0">
                            Gelar Tutur Karya menjadi wadah penyampaian hasil perkembangan belajar siswa
                            kepada orang tua/wali bersama guru kelas.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="gtk-info-card p-4">
                        <div class="gtk-info-icon accent mb-3">
                            <i class="ri-guide-line"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Cara Memilih Jadwal</h3>
                        <ol class="gtk-step-list mb-0">
                            <li>Cari dan pilih data siswa.</li>
                            <li>Verifikasi dengan NIS siswa.</li>
                            <li>Masuk ke portal dan pilih sesi yang tersedia.</li>
                        </ol>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="gtk-info-card p-4">
                        <div class="gtk-info-icon warning mb-3">
                            <i class="ri-calendar-event-line"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Periode &amp; Kontak</h3>
                        <div class="gtk-section-text mb-2">
                            <div class="fw-semibold text-dark">{{ $kegiatan['nama'] ?? 'Belum ada kegiatan aktif' }}</div>
                            @if ($kegiatan)
                                <div class="mt-2">
                                    <i class="ri-calendar-2-line me-1"></i>
                                    {{ \Illuminate\Support\Carbon::parse($kegiatan['pemilihan_mulai'])->format('d M Y') }}
                                    &ndash;
                                    {{ \Illuminate\Support\Carbon::parse($kegiatan['pemilihan_selesai'])->format('d M Y') }}
                                </div>
                            @endif
                            <div class="mt-1">
                                <i class="ri-customer-service-2-line me-1"></i>
                                Hubungi panitia {{ config('app.name') }} jika membutuhkan bantuan.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
