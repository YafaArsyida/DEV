<!doctype html>
<html lang="id">

    <head>
        @include('template.v_head')
        <title>Bukti Jadwal | {{ $kegiatan['nama'] ?? 'Gelar Tutur Karya' }}</title>
        <style>
            body {
                background: #eef1f6;
            }

            .gtk-paper {
                max-width: 820px;
                margin: 2rem auto;
                background: #fff;
                border-radius: 1rem;
                box-shadow: 0 1rem 3rem rgba(15, 23, 42, .12);
                padding: 2.5rem;
            }

            .gtk-paper-head {
                display: flex;
                align-items: center;
                gap: 1rem;
                border-bottom: 3px double #334155;
                padding-bottom: 1rem;
                margin-bottom: 1.5rem;
            }

            .gtk-paper-head img {
                height: 62px;
                width: auto;
            }

            .gtk-identitas td {
                padding: .35rem 0;
                vertical-align: top;
            }

            .gtk-jadwal-box {
                border: 2px dashed #94a3b8;
                border-radius: 1rem;
                padding: 1.25rem 1.5rem;
                background: #f8fafc;
            }

            .gtk-sign {
                margin-top: 3rem;
                display: flex;
                justify-content: space-between;
                gap: 2rem;
            }

            .gtk-sign div {
                width: 220px;
                text-align: center;
            }

            .gtk-sign .line {
                margin-top: 4rem;
                border-top: 1px solid #334155;
                padding-top: .35rem;
            }

            @media print {
                @page {
                    size: A4;
                    margin: 12mm;
                }

                body {
                    background: #fff;
                }

                .no-print {
                    display: none !important;
                }

                .gtk-paper {
                    max-width: 100%;
                    margin: 0;
                    padding: 0;
                    box-shadow: none;
                    border-radius: 0;
                }
            }
        </style>
    </head>

    <body>
        <div class="container">
            <div class="d-flex justify-content-between align-items-center gap-2 py-3 no-print" style="max-width: 820px; margin: 0 auto;">
                <a href="{{ route('gtk.portal.jadwal') }}" class="btn btn-light rounded-pill px-3">
                    <i class="ri-arrow-left-line me-1"></i> Kembali
                </a>
                <button type="button" class="btn btn-primary rounded-pill px-4" onclick="window.print()">
                    <i class="ri-printer-line me-1"></i> Cetak
                </button>
            </div>

            <div class="gtk-paper">
                <div class="gtk-paper-head">
                    <img src="{{ asset('assets/logo/atas.jpg') }}" alt="Logo Sekolah">
                    <div>
                        <h5 class="fw-bold mb-0 text-uppercase">{{ config('app.name') }}</h5>
                        <div class="text-muted fs-13">{{ $jenjang['sekolah'] ?? 'Sekolah' }}</div>
                        <small class="text-muted">Tahun Ajaran {{ $kegiatan['tahun_ajaran'] ?? '-' }}</small>
                    </div>
                </div>

                <div class="text-center mb-4">
                    <h4 class="fw-bold text-uppercase mb-1">Bukti Pemilihan Jadwal</h4>
                    <div class="text-muted">Gelar Tutur Karya</div>
                    <div class="mt-2">
                        <span class="badge bg-success-subtle text-success px-3 py-2">No. Referensi {{ $booking['id'] }}</span>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-sm-7">
                        <div class="text-uppercase text-muted fs-12 fw-semibold mb-2">Identitas Siswa</div>
                        <table class="gtk-identitas fs-14 w-100">
                            <tr>
                                <td style="width: 120px;">Nama</td>
                                <td style="width: 12px;">:</td>
                                <td class="fw-semibold">{{ $siswa['nama'] }}</td>
                            </tr>
                            <tr>
                                <td>Nomor Induk</td>
                                <td>:</td>
                                <td>{{ $siswa['nomor_induk'] }}</td>
                            </tr>
                            <tr>
                                <td>Jenjang</td>
                                <td>:</td>
                                <td>{{ $jenjang['nama'] ?? $siswa['jenjang_id'] }}</td>
                            </tr>
                            <tr>
                                <td>Kelas</td>
                                <td>:</td>
                                <td>{{ $kelas['nama'] ?? $siswa['kelas_id'] }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-sm-5">
                        <div class="text-uppercase text-muted fs-12 fw-semibold mb-2">Kegiatan</div>
                        <div class="fs-14 fw-semibold">{{ $kegiatan['nama'] ?? '-' }}</div>
                        <div class="text-muted fs-13 mt-1">{{ $kegiatan['deskripsi'] ?? '' }}</div>
                    </div>
                </div>

                <div class="gtk-jadwal-box mb-4">
                    <div class="text-uppercase text-muted fs-12 fw-semibold mb-2">Jadwal Presentasi</div>
                    <div class="row g-3">
                        <div class="col-6 col-sm-3">
                            <small class="text-muted d-block">Hari</small>
                            <span class="fw-semibold">{{ $slot['hari'] ?? '-' }}</span>
                        </div>
                        <div class="col-6 col-sm-3">
                            <small class="text-muted d-block">Tanggal</small>
                            <span class="fw-semibold">{{ $slot ? \App\Services\Gtk\GtkDemoStore::formatTanggal($slot['tanggal'], false) : '-' }}</span>
                        </div>
                        <div class="col-6 col-sm-3">
                            <small class="text-muted d-block">Sesi</small>
                            <span class="fw-semibold">{{ $slot['sesi_nama'] ?? '-' }}</span>
                        </div>
                        <div class="col-6 col-sm-3">
                            <small class="text-muted d-block">Jam</small>
                            <span class="fw-semibold">{{ $slot['jam'] ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="fs-13 text-muted">
                    <p class="mb-1"><strong class="text-dark">Catatan:</strong></p>
                    <ol class="mb-0 ps-3">
                        <li>Bukti ini merupakan tanda pemilihan jadwal presentasi Gelar Tutur Karya.</li>
                        <li>Hadir 10 menit sebelum sesi dimulai dan membawa bukti ini.</li>
                        <li>Perubahan jadwal hanya dapat dilakukan selama periode perubahan dibuka.</li>
                    </ol>
                </div>

                <div class="gtk-sign fs-14">
                    <div>
                        <div>Siswa</div>
                        <div class="line">{{ $siswa['nama'] }}</div>
                    </div>
                    <div>
                        <div>Panitia GTK</div>
                        <div class="line">(..............................)</div>
                    </div>
                </div>

                <div class="text-end text-muted fs-12 mt-4">
                    Dicetak pada {{ $store->demoNow()->format('d M Y H:i') }} &bull; Mode demo
                </div>
            </div>
        </div>

        @include('template.v_script')
    </body>

</html>
