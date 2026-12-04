@php
    $message = $message ?? 'Seluruh data kegiatan, jadwal, siswa, dan pemesanan pada halaman ini adalah data dummy. Belum ada data yang diambil dari database dan seluruh perubahan hanya berlaku pada state demo.';
@endphp

<div class="alert alert-warning border-0 rounded-4 d-flex align-items-start gap-2 mb-4" role="alert">
    <i class="ri-information-line fs-18 lh-1 mt-1"></i>
    <div class="fs-13">
        <span class="fw-semibold">Mode demonstrasi.</span>
        {{ $message }}
    </div>
</div>
