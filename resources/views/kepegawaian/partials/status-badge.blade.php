@php
    $status = $status ?? '-';
    $tone = match ($status) {
        'Aktif', 'Hadir', 'Disetujui', 'Tersedia', 'Dibayarkan', 'Sudah Diproses' => 'success',
        'Terlambat', 'Menunggu', 'Menunggu Verifikasi', 'Akan Berakhir', 'Diproses', 'Sebagian Diproses' => 'warning',
        'Izin', 'Cuti', 'Kontrak', 'Pegawai Kontrak' => 'info',
        'Sakit' => 'primary',
        'Alpha', 'Ditolak', 'Nonaktif', 'Tidak Ada', 'Selesai', 'Belum Diproses' => 'danger',
        default => 'secondary',
    };
@endphp

<span class="badge bg-{{ $tone }}-subtle text-{{ $tone }}">{{ $status }}</span>
