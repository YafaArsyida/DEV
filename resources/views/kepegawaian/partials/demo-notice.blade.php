@php
    $message = $message ?? 'Seluruh data pegawai, presensi, cuti, dan penggajian pada halaman ini adalah data ilustrasi. Belum ada data yang diambil dari database dan belum ada proses yang dijalankan.';
@endphp

<div class="alert alert-warning border-0 rounded-4 d-flex align-items-start gap-2 mb-4" role="alert">
    <i class="ri-information-line fs-18 lh-1 mt-1"></i>
    <div class="fs-13">
        <span class="fw-semibold">Mode demonstrasi.</span>
        {{ $message }}
    </div>
</div>
