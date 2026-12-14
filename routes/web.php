<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Akademik\AkademikDashboard;
use App\Http\Controllers\Akademik\AkademikSetupController;
use App\Http\Controllers\Akademik\EkstrakurikulerSiswa;
use App\Http\Controllers\Akademik\JenjangController;
use App\Http\Controllers\Akademik\KelasController;
use App\Http\Controllers\Akademik\LaporanController;
use App\Http\Controllers\Akademik\PenempatanEkstrakurikulerSiswa;
use App\Http\Controllers\Akademik\PenempatanSiswaController;
use App\Http\Controllers\Akademik\SiswaController;
use App\Http\Controllers\Akademik\TahunAjaranController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\JadwalMengajarController;
use App\Http\Controllers\PeriodeAkademikController;
use App\Http\Controllers\PPDB\PPDBAdminController;
use App\Http\Controllers\PPDB\PPDBLandingController;
use App\Http\Controllers\Portal\PortalController;
use App\Http\Controllers\Akuntansi\AkuntansiController;
use App\Http\Controllers\Akuntansi\AkuntansiDashboard;
use App\Http\Controllers\Akuntansi\AkuntansiDaftarKasBank;
use App\Http\Controllers\Akuntansi\AkuntansiJurnalDetail;
use App\Http\Controllers\Akuntansi\AkuntansiKonfigurasiJurnal;
use App\Http\Controllers\Akuntansi\Laporan\AkuntansiLaporanArusKas;
use App\Http\Controllers\Akuntansi\Laporan\AkuntansiLaporanBukuBesar;
use App\Http\Controllers\Akuntansi\Laporan\AkuntansiLaporanJurnalUmum;
use App\Http\Controllers\Akuntansi\Laporan\AkuntansiLaporanLabaRugi;
use App\Http\Controllers\Akuntansi\Laporan\AkuntansiLaporanNeraca;
use App\Http\Controllers\Akuntansi\Laporan\AkuntansiLaporanPendapatan;
use App\Http\Controllers\Akuntansi\Laporan\AkuntansiLaporanPengeluaran;
use App\Http\Controllers\Kepegawaian\AdministrasiController as KepegawaianAdministrasiController;
use App\Http\Controllers\Kepegawaian\KepegawaianDashboardController;
use App\Http\Controllers\Kepegawaian\LaporanController as KepegawaianLaporanController;
use App\Http\Controllers\Kepegawaian\MasterKepegawaianController;
use App\Http\Controllers\Kepegawaian\PegawaiController;
use App\Http\Controllers\Kepegawaian\PenggajianController as KepegawaianPenggajianController;
use App\Http\Controllers\Kepegawaian\PresensiController as KepegawaianPresensiController;
use App\Http\Controllers\Gtk\GtkController;
use App\Http\Controllers\Gtk\GtkPortalController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\Keuangan\DokumenAdministrasi;
use App\Http\Controllers\Keuangan\JenisTagihanSiswa;
use App\Http\Controllers\Keuangan\JenjangTahunAjar;
use App\Http\Controllers\Keuangan\KeuanganDashboard;
use App\Http\Controllers\Keuangan\KonfigurasiTagihanSiswa;
use App\Http\Controllers\Keuangan\LaporanEduPayPegawai;
use App\Http\Controllers\Keuangan\LaporanEduPaySiswa;
use App\Http\Controllers\Keuangan\LaporanPembayaranTagihanSiswa;
use App\Http\Controllers\Keuangan\LaporanRekapitulasiKeuanganSiswa;
use App\Http\Controllers\Keuangan\LaporanTabunganPegawai;
use App\Http\Controllers\Keuangan\LaporanTabunganSiswa;
use App\Http\Controllers\Keuangan\LaporanTagihanSiswa;
use App\Http\Controllers\Keuangan\PenggunaJenjang;
use App\Http\Controllers\Keuangan\TagihanSiswa;
use App\Http\Controllers\Keuangan\TransaksiEduPayPegawai;
use App\Http\Controllers\Keuangan\TransaksiEduPaySiswa;
use App\Http\Controllers\Akuntansi\TransaksiPendapatanLainnya;
use App\Http\Controllers\Akuntansi\TransaksiPengeluaran;
use App\Http\Controllers\Keuangan\TransaksiTabunganPegawai;
use App\Http\Controllers\Keuangan\TransaksiTabunganSiswa;
use App\Http\Controllers\Keuangan\TransaksiTagihanSiswa;
use App\Http\Controllers\KoperasiPintarAdministrasiProduk;
use App\Http\Controllers\KoperasiPintarDashboard;
use App\Http\Controllers\KoperasiPintarPembelianProduk;
use App\Http\Controllers\KoperasiPintarPengembalianProduk;
use App\Http\Controllers\KoperasiPintarPenjualanProduk;
use App\Http\Controllers\LandingEkstrakurikuler;
use App\Http\Controllers\ManajemenKepegawaian;
use App\Http\Controllers\SmartCanteenAdministrasiKantin;
use App\Http\Controllers\SmartCanteenAdministrasiProduk;
use App\Http\Controllers\SmartCanteenDashboard;
use App\Http\Controllers\SmartCanteenLaporanTransaksi;
use App\Http\Controllers\SmartCanteenSettlementTransaksi;
use App\Http\Controllers\SmartCanteenTransaksiProduk;
use App\Http\Controllers\SmartPassAdministrasiPegawai;
use App\Http\Controllers\SmartPassDashboard;
use App\Http\Controllers\SmartPassLaporanFingerSpotPegawai;
use App\Http\Controllers\SmartPassLaporanPresensiPegawai;
use App\Http\Controllers\SmartPassPresensiPegawai;



// KEUANGAN
use App\Http\Controllers\Keuangan\PenempatanSiswaController as KeuanganPenempatanSiswaController;
use App\Http\Controllers\PenugasanGuruController;
use App\Http\Controllers\PenugasanWaliKelasController;
use App\Http\Controllers\PPDB\Auth\LoginController as AuthLoginController;
use App\Http\Controllers\PPDB\Auth\RegisterController as PPDBRegisterController;
use App\Http\Controllers\PPDB\PPDBOrangTuaController;
use App\Http\Controllers\PPDB\PPDBBerkasController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*
|--------------------------------------------------------------------------
| Portal
|--------------------------------------------------------------------------
*/

Route::get('/', [PortalController::class, 'index'])
    ->name('portal');



/*
|--------------------------------------------------------------------------
| Publik
|--------------------------------------------------------------------------
*/
Route::get('/ekstrakurikuler', [LandingEkstrakurikuler::class, 'index'])
    ->name('landing.ekstrakurikuler');

// Landing page PPDB
Route::get('/ppdb', [PPDBLandingController::class, 'index'])
    ->name('ppdb.landing');

Route::prefix('ppdb')->name('ppdb.')->group(function () {
    Route::get('/sd', [PPDBLandingController::class, 'sd'])
        ->name('sd');

    Route::get('/tk', [PPDBLandingController::class, 'tk'])
        ->name('tk');

    Route::get('/kb-b', [PPDBLandingController::class, 'kb_b'])
        ->name('kb-b');

    Route::get('/kb-a', [PPDBLandingController::class, 'kb_a'])
        ->name('kb-a');
});



/*
|--------------------------------------------------------------------------
| PPDB - PUBLIC / GUEST
|--------------------------------------------------------------------------
*/

Route::prefix('ppdb/{jenjang}')
    ->name('ppdb.')
    ->middleware('guest')
    ->group(function () {

        // REGISTRASI
        Route::get('/daftar', [PPDBRegisterController::class, 'index'])
            ->name('daftar');

        // LOGIN
        Route::get('/login', [AuthLoginController::class, 'index'])
            ->name('login');

        Route::post('/login', [AuthLoginController::class, 'authenticate'])
            ->name('authenticate');
    });


/*
|--------------------------------------------------------------------------
| PPDB - ORANG TUA / AUTHENTICATED
|--------------------------------------------------------------------------
*/

Route::prefix('ppdb/{jenjang}')
    ->name('ppdb.')
    ->middleware(['auth', 'peran:ORANG_TUA'])
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [PPDBOrangTuaController::class, 'dashboard'])
            ->name('dashboard');

        // PROFIL ORANG TUA
        Route::get('/profil', [PPDBOrangTuaController::class, 'profil'])
            ->name('profil');

        // PREVIEW BERKAS
        // Route::get('/berkas/preview/{berkasId}', [PPDBOrangTuaController::class, 'show'])
        //     ->name('berkas.preview');

        // STATUS PENDAFTARAN
        Route::get('/pendaftaran/status', [PPDBOrangTuaController::class, 'status'])
            ->name('pendaftaran.status');

        Route::post(
            '/pendaftaran/kirim-ulang/{ppdb_pendaftaran_id}',
            [PPDBOrangTuaController::class, 'kirimUlang']
        )->name('pendaftaran.kirim-ulang');

        // FORMULIR PENDAFTARAN
        Route::get('/pendaftaran/jalur', [PPDBOrangTuaController::class, 'jalur'])
            ->name('pendaftaran.jalur');

        Route::get('/pendaftaran/data-siswa', [PPDBOrangTuaController::class, 'dataSiswa'])
            ->name('pendaftaran.data-siswa');

        Route::get('/pendaftaran/orang-tua', [PPDBOrangTuaController::class, 'orangTua'])
            ->name('pendaftaran.orang-tua');

        Route::get('/pendaftaran/alamat', [PPDBOrangTuaController::class, 'alamat'])
            ->name('pendaftaran.alamat');

        Route::get('/pendaftaran/pendidikan', [PPDBOrangTuaController::class, 'pendidikan'])
            ->name('pendaftaran.pendidikan');

        Route::get('/pendaftaran/berkas', [PPDBOrangTuaController::class, 'berkas'])
            ->name('pendaftaran.berkas');

        Route::get('/pendaftaran/review', [PPDBOrangTuaController::class, 'review'])
            ->name('pendaftaran.review');

        // LOGOUT
        Route::post('/logout', [AuthLoginController::class, 'logOut'])
            ->name('logout');
    });


/*
|--------------------------------------------------------------------------
| Guest Auth Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/ppdb/berkas/preview/{berkasId}', [
        PPDBBerkasController::class,
        'preview',
    ])->name('ppdb.berkas.preview');

    Route::get('/ppdb/kartu-aljabar/{pendaftaranId}', [
        PPDBBerkasController::class,
        'cetak',
    ])->name('ppdb.kartu-aljabar.pdf');

    Route::get('/ppdb/formulir-pendaftaran/{pendaftaranId}', [
        PPDBBerkasController::class,
        'cetakFormulir',
    ])->name('ppdb.formulir-pendaftaran.pdf');

    Route::get('/ppdb/buku-induk/{pendaftaranId}', [
        PPDBBerkasController::class,
        'cetakBukuInduk',
    ])->name('ppdb.buku-induk.pdf');

});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])
        ->name('login.index');

    Route::post('/login', [LoginController::class, 'authenticate'])
        ->name('login.authenticate');
});

/*
|--------------------------------------------------------------------------
| Logout Admin
|--------------------------------------------------------------------------
*/
Route::post('/logout', [
    LoginController::class,
    'logOut',
])->middleware('auth')->name('logout');




// Route::middleware(['auth', 'peran:SUPERADMIN,ADMINISTRASI,KANTIN'])->group(function () {
//     // SMARTCANTEEN 
//     Route::get('/smartCanteen/dashboard', [SmartCanteenDashboard::class, 'index'])->name('smartCanteen.dashboard');

//     Route::get('/smartCanteen/administrasi/kantin', [SmartCanteenAdministrasiKantin::class, 'index'])->name('smartCanteen.administrasi.kantin');
//     Route::get('/smartCanteen/administrasi/produk', [SmartCanteenAdministrasiProduk::class, 'index'])->name('smartCanteen.administrasi.produk');

//     Route::get('/smartCanteen/transaksi/produk', [SmartCanteenTransaksiProduk::class, 'index'])->name('smartCanteen.transaksi.produk');

//     Route::get('/smartCanteen/laporan/transaksi',  [SmartCanteenLaporanTransaksi::class, 'index'])->name('smartCanteen.laporan.transaksi');
//     Route::get('/smartCanteen/laporan/transaksi/pdf',  [SmartCanteenLaporanTransaksi::class, 'cetakPDF'])->name('smartCanteen.laporan.transaksi.pdf');

//     Route::get('/smartCanteen/settlement/transaksi',  [SmartCanteenSettlementTransaksi::class, 'index'])->name('smartCanteen.settlement.transaksi');
//     // END SMARTCANTEEN 

//     // KOPERASIPINTAR
//     // master
//     Route::get('/koperasiPintar/dashboard', [KoperasiPintarDashboard::class, 'index'])->name('koperasiPintar.dashboard');
//     Route::get('/koperasiPintar/administrasi/produk', [KoperasiPintarAdministrasiProduk::class, 'index'])->name('koperasiPintar.administrasi.produk');

//     // transaksi
//     Route::get('/koperasiPintar/pembelian/produk', [KoperasiPintarPembelianProduk::class, 'index'])->name('koperasiPintar.pembelian.produk');
//     Route::get('/koperasiPintar/pengembalian/produk', [KoperasiPintarPengembalianProduk::class, 'index'])->name('koperasiPintar.pengembalian.produk');
//     Route::get('/koperasiPintar/penjualan/produk', [KoperasiPintarPenjualanProduk::class, 'index'])->name('koperasiPintar.penjualan.produk');
//     // END KOPERASIPINTAR

//     // SMARTPASS
//     Route::get('/smartPass/dashboard', [SmartPassDashboard::class, 'index'])->name('smartPass.dashboard');
    
//     Route::get('/smartPass/administrasi/pegawai', [SmartPassAdministrasiPegawai::class, 'index'])->name('smartPass.administrasi.pegawai');
//     Route::get('/smartPass/administrasi/siswa', [SmartPassAdministrasiPegawai::class, 'index'])->name('smartPass.administrasi.siswa');

//     Route::get('/smartPass/laporan/pegawai', [SmartPassLaporanPresensiPegawai::class, 'index'])->name('smartPass.laporan.pegawai');
//     Route::get('/smartPass/laporan-fingerspot/pegawai', [SmartPassLaporanFingerSpotPegawai::class, 'index'])->name('smartPass.laporan-fingerspot.pegawai');

//     Route::get('/smartPass/presensi/pegawai', [SmartPassPresensiPegawai::class, 'index'])->name('smartPass.presensi.pegawai');
//     // SMARTPASS
// });


// SISTEM
// JENJANG TAHUN AJAR
// Route::middleware(['auth', 'peran:SUPERADMIN,ADMINISTRASI'])->group(function () {
//     Route::middleware(['auth'])->get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

//     Route::get('/administrasi/manajemen-kepegawaian',  [ManajemenKepegawaian::class, 'index'])->name('administrasi.manajemen-kepegawaian');

/*
|--------------------------------------------------------------------------
| Jadwal Mengajar (Guru)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'peran:GURU'])
    ->prefix('akademik')
    ->name('akademik.')
    ->group(function () {
        Route::get('/jadwal-mengajar-saya', [JadwalMengajarController::class, 'saya'])
            ->name('jadwal-mengajar-saya');
    });

Route::middleware(['auth', 'peran:SUPERADMIN,ADMIN,KEUANGAN,PETUGAS_SPMB'])->group(function () {
    /*
    |--------------------------------------------------------------------------
    | PPDB
    |--------------------------------------------------------------------------
    */
    Route::prefix('ppdb/admin')
        ->name('ppdb.admin.')
        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | Dashboard
            |--------------------------------------------------------------------------
            */
            Route::get('/', [PPDBAdminController::class, 'index'])
                ->name('dashboard');

            Route::get('/pendaftar', [PPDBAdminController::class, 'pendaftar'])
                ->name('pendaftar');

            Route::get('/verifikasi', [PPDBAdminController::class, 'verifikasi'])
                ->name('verifikasi');

            Route::get('/seleksi', [PPDBAdminController::class, 'seleksi'])
                ->name('seleksi');

            Route::get('/pengumuman', [PPDBAdminController::class, 'pengumuman'])
                ->name('pengumuman');

            Route::get('/daftar-ulang', [PPDBAdminController::class, 'daftarUlang'])
                ->name('daftar-ulang');

            Route::get('/laporan', [PPDBAdminController::class, 'laporan'])
                ->name('laporan');

            Route::get('/laporan/pdf', [PPDBAdminController::class, 'cetakLaporan'])
                ->name('laporan.pdf');

            Route::get('/laporan/{pendaftaranId}/berkas.zip', [
                PPDBAdminController::class,
                'unduhBerkas',
            ])->whereNumber('pendaftaranId')->name('laporan.berkas.zip');

            Route::get('/pengaturan', [PPDBAdminController::class, 'pengaturan'])
                ->name('pengaturan');

            Route::get('/jadwal-kegiatan', [PPDBAdminController::class, 'jadwalKegiatan'])
                ->name('jadwal-kegiatan');

            Route::get('/akses-petugas', [PPDBAdminController::class, 'aksesPetugas'])
                ->middleware('peran:SUPERADMIN,ADMIN,PETUGAS_SPMB')
                ->name('akses-petugas');

            Route::get('/berkas/preview/{berkasId}', [PPDBAdminController::class, 'showBerkas',])
                ->name('berkas.preview');
        });

    /*
    |--------------------------------------------------------------------------
    | Akademik
    |--------------------------------------------------------------------------
    */

    Route::prefix('akademik')
        ->name('akademik.')
        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | Dashboard
            |--------------------------------------------------------------------------
            */

            Route::get('/', [AkademikDashboard::class, 'index'])
                ->name('dashboard');

            Route::get('/jenjang', [JenjangController::class, 'index'])
                ->name('jenjang');

            Route::get('/tahun-ajaran', [TahunAjaranController::class, 'index'])
                ->name('tahun-ajaran');

            Route::get('/semester', [PeriodeAkademikController::class, 'index'])
                ->name('semester');

            Route::get('/kelas', [KelasController::class, 'index'])
                ->name('kelas');

            Route::get('/mata-pelajaran', [MataPelajaranController::class, 'index'])
                ->name('mata-pelajaran');

            Route::get('/data-guru', [GuruController::class, 'index'])
                ->name('data-guru');

            Route::get('/penugasan-guru', [PenugasanGuruController::class, 'index'])
                ->name('penugasan-guru');

            Route::get('/penugasan-wali-kelas', [PenugasanWaliKelasController::class, 'index'])
                ->name('penugasan-wali-kelas');

            Route::get('/jadwal-mengajar', [JadwalMengajarController::class, 'index'])
                ->name('jadwal-mengajar');

            Route::get('/penilaian-akademik', [AkademikSetupController::class, 'penilaianAkademik'])
                ->name('penilaian-akademik');

            Route::get('/siswa', [SiswaController::class, 'index'])
                ->name('siswa');

            Route::get('/penempatan-siswa', [PenempatanSiswaController::class, 'index'])
                ->name('penempatan-siswa');


            /*
            |--------------------------------------------------------------------------
            | Ekstrakurikuler
            |--------------------------------------------------------------------------
            */

            Route::get('/ekstrakurikuler', [EkstrakurikulerSiswa::class, 'index'])
                ->name('ekstrakurikuler');

            Route::get('/penempatan-ekstrakurikuler', [PenempatanEkstrakurikulerSiswa::class, 'index'])
                ->name('penempatan-ekstrakurikuler');

            Route::get('/ekstrakurikuler-siswa/pdf', [EkstrakurikulerSiswa::class, 'cetakPDF'])
                ->name('ekstrakurikuler-siswa.pdf');

            Route::get('/ekstrakurikuler-siswa/siswapdf', [EkstrakurikulerSiswa::class, 'cetakSiswaPDF'])
                ->name('ekstrakurikuler-siswa.siswapdf');

            Route::get('/laporan', [LaporanController::class, 'index'])
                ->name('laporan');
        });

        
    /*
    |--------------------------------------------------------------------------
    | Keuangan
    |--------------------------------------------------------------------------
    */
    Route::prefix('keuangan')
        ->name('keuangan.')
        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | Dashboard
            |--------------------------------------------------------------------------
            */
            Route::get('/', [KeuanganDashboard::class, 'index'])
                ->name('dashboard');

             /*
            |--------------------------------------------------------------------------
            | Sistem
            |--------------------------------------------------------------------------
            */
            Route::prefix('sistem')
                ->name('sistem.')
                ->group(function () {

                    Route::get('/jenjang-tahun-ajar', [JenjangTahunAjar::class, 'index'])
                        ->name('jenjang-tahun-ajar');

                    Route::get('/dokumen-administrasi', [DokumenAdministrasi::class, 'index'])
                        ->name('dokumen-administrasi');

                    Route::get('/pengguna-jenjang', [PenggunaJenjang::class, 'index'])
                        ->name('pengguna-jenjang');
                });

            /*
            |--------------------------------------------------------------------------
            | Administrasi
            |--------------------------------------------------------------------------
            */
            Route::prefix('administrasi')
                ->name('administrasi.')
                ->group(function () {

                    /*
                    |--------------------------------------------------------------------------
                    | Penempatan Siswa
                    |--------------------------------------------------------------------------
                    */
                    Route::get('/penempatan-siswa', [KeuanganPenempatanSiswaController::class, 'index'])
                        ->name('penempatan-siswa');

                });




            /*
            |--------------------------------------------------------------------------
            | Tagihan
            |--------------------------------------------------------------------------
            */
            Route::prefix('tagihan')
                ->name('tagihan.')
                ->group(function () {

                    /*
                    |--------------------------------------------------------------------------
                    | Konfigurasi Tagihan
                    |--------------------------------------------------------------------------
                    */
                    Route::get('/konfigurasi', [KonfigurasiTagihanSiswa::class, 'index'])
                        ->name('konfigurasi');


                    /*
                    |--------------------------------------------------------------------------
                    | Tagihan Siswa
                    |--------------------------------------------------------------------------
                    */
                    Route::get('/siswa', [TagihanSiswa::class, 'index'])
                        ->name('siswa');

                    Route::get('/siswa/pdf', [TagihanSiswa::class, 'cetakPDF'])
                        ->name('siswa.pdf');

                    Route::get('/siswa/detail-pdf', [TagihanSiswa::class, 'detailPDF'])
                        ->name('siswa.detail-pdf');


                    /*
                    |--------------------------------------------------------------------------
                    | Jenis Tagihan
                    |--------------------------------------------------------------------------
                    */
                    Route::get('/jenis', [JenisTagihanSiswa::class, 'index'])
                        ->name('jenis');

                    Route::get('/jenis/pdf', [JenisTagihanSiswa::class, 'cetakPDF'])
                        ->name('jenis.pdf');

                    Route::get('/jenis/detail-pdf', [JenisTagihanSiswa::class, 'detailPDF'])
                        ->name('jenis.detail-pdf');
                });


            /*
            |--------------------------------------------------------------------------
            | Transaksi
            |--------------------------------------------------------------------------
            */
            Route::prefix('transaksi')
                ->name('transaksi.')
                ->group(function () {

                    /*
                    |--------------------------------------------------------------------------
                    | Tagihan Siswa
                    |--------------------------------------------------------------------------
                    */
                    Route::get('/tagihan-siswa', [TransaksiTagihanSiswa::class, 'index'])
                        ->name('tagihan-siswa');

                    Route::get('/tagihan-siswa/{transaksiId}', [TransaksiTagihanSiswa::class, 'kuitansiPDF'])
                        ->name('tagihan-siswa.kuitansi');


                    /*
                    |--------------------------------------------------------------------------
                    | Transaksi Siswa
                    |--------------------------------------------------------------------------
                    */
                    Route::get('/tabungan-siswa', [TransaksiTabunganSiswa::class, 'index'])
                        ->name('tabungan-siswa');

                    Route::get('/tabungan-siswa/{tabunganId}', [TransaksiTabunganSiswa::class, 'kuitansiPDF'])
                        ->name('tabungan-siswa.kuitansi');

                    Route::get('/edupay-siswa', [TransaksiEduPaySiswa::class, 'index'])
                        ->name('edupay-siswa');

                    Route::get('/edupay-siswa/{eduPayId}', [TransaksiEduPaySiswa::class, 'kuitansiPDF'])
                        ->name('edupay-siswa.kuitansi');


                    /*
                    |--------------------------------------------------------------------------
                    | Transaksi Pegawai
                    |--------------------------------------------------------------------------
                    */
                    Route::get('/edupay-pegawai', [TransaksiEduPayPegawai::class, 'index'])
                        ->name('edupay-pegawai');

                    Route::get('/edupay-pegawai/{eduPayId}', [TransaksiEduPayPegawai::class, 'kuitansiPDF'])
                        ->name('edupay-pegawai.kuitansi');

                    Route::get('/tabungan-pegawai', [TransaksiTabunganPegawai::class, 'index'])
                        ->name('tabungan-pegawai');

                    Route::get('/tabungan-pegawai/{tabunganId}', [TransaksiTabunganPegawai::class, 'kuitansiPDF'])
                        ->name('tabungan-pegawai.kuitansi');


                    /*
                    |--------------------------------------------------------------------------
                    | Pendapatan
                    |--------------------------------------------------------------------------
                    */
                    Route::get('/pendapatan-lainnya', function () {
                        return redirect()->route('akuntansi.transaksi.pendapatan-lainnya', request()->query(), 302);
                    })->name('pendapatan-lainnya');

                    Route::get('/pendapatan-lainnya/pdf', function () {
                        return redirect()->route('akuntansi.transaksi.pendapatan-lainnya.pdf', request()->query(), 302);
                    })->name('pendapatan-lainnya.pdf');


                    /*
                    |--------------------------------------------------------------------------
                    | Pengeluaran
                    |--------------------------------------------------------------------------
                    */
                    Route::get('/pengeluaran', function () {
                        return redirect()->route('akuntansi.transaksi.pengeluaran', request()->query(), 302);
                    })->name('pengeluaran');

                    Route::get('/pengeluaran/pdf', function () {
                        return redirect()->route('akuntansi.transaksi.pengeluaran.pdf', request()->query(), 302);
                    })->name('pengeluaran.pdf');
                });
            

            /*
            |--------------------------------------------------------------------------
            | Laporan
            |--------------------------------------------------------------------------
            */
            Route::prefix('laporan')
                ->name('laporan.')
                ->group(function () {

                    /*
                    |--------------------------------------------------------------------------
                    | Pembayaran
                    |--------------------------------------------------------------------------
                    */
                    Route::prefix('pembayaran')
                        ->name('pembayaran.')
                        ->group(function () {

                            Route::get('/tagihan-siswa', [LaporanPembayaranTagihanSiswa::class, 'index'])
                                ->name('tagihan-siswa');

                            Route::get('/tagihan-siswa/pdf', [LaporanPembayaranTagihanSiswa::class, 'cetakPDF'])
                                ->name('tagihan-siswa.pdf');
                        });


                    /*
                    |--------------------------------------------------------------------------
                    | Tagihan
                    |--------------------------------------------------------------------------
                    */
                    Route::prefix('tagihan')
                        ->name('tagihan.')
                        ->group(function () {

                            Route::get('/siswa', [LaporanTagihanSiswa::class, 'index'])
                                ->name('siswa');

                            Route::get('/siswa/{msPenempatanSiswaId}', [LaporanTagihanSiswa::class, 'generatePDF'])
                                ->name('siswa.pdf');

                            Route::get('/kelas/{ms_kelas_id}', [LaporanTagihanSiswa::class, 'generatePDFByClass'])
                                ->name('kelas.pdf');
                        });


                    /*
                    |--------------------------------------------------------------------------
                    | Siswa
                    |--------------------------------------------------------------------------
                    */
                    Route::prefix('siswa')
                        ->name('siswa.')
                        ->group(function () {

                            /*
                            |--------------------------------------------------------------------------
                            | Tabungan Siswa
                            |--------------------------------------------------------------------------
                            */
                            Route::get('/tabungan', [LaporanTabunganSiswa::class, 'index'])
                                ->name('tabungan');

                            Route::get('/tabungan/pdf', [LaporanTabunganSiswa::class, 'cetakPDF'])
                                ->name('tabungan.pdf');

                            Route::get('/tabungan/saldo/pdf', [LaporanTabunganSiswa::class, 'cetakSaldoPDF'])
                                ->name('tabungan.saldo.pdf');


                            /*
                            |--------------------------------------------------------------------------
                            | EduPay Siswa
                            |--------------------------------------------------------------------------
                            */
                            Route::get('/edupay', [LaporanEduPaySiswa::class, 'index'])
                                ->name('edupay');

                            Route::get('/edupay/pdf', [LaporanEduPaySiswa::class, 'cetakPDF'])
                                ->name('edupay.pdf');

                            Route::get('/edupay/saldo/pdf', [LaporanEduPaySiswa::class, 'cetakSaldoPDF'])
                                ->name('edupay.saldo.pdf');
                        });


                    /*
                    |--------------------------------------------------------------------------
                    | Pegawai
                    |--------------------------------------------------------------------------
                    */
                    Route::prefix('pegawai')
                        ->name('pegawai.')
                        ->group(function () {

                            /*
                            |--------------------------------------------------------------------------
                            | Tabungan Pegawai
                            |--------------------------------------------------------------------------
                            */
                            Route::get('/tabungan', [LaporanTabunganPegawai::class, 'index'])
                                ->name('tabungan');

                            Route::get('/tabungan/pdf', [LaporanTabunganPegawai::class, 'cetakPDF'])
                                ->name('tabungan.pdf');

                            Route::get('/tabungan/saldo/pdf', [LaporanTabunganPegawai::class, 'cetakSaldoPDF'])
                                ->name('tabungan.saldo.pdf');


                            /*
                            |--------------------------------------------------------------------------
                            | EduPay Pegawai
                            |--------------------------------------------------------------------------
                            */
                            Route::get('/edupay', [LaporanEduPayPegawai::class, 'index'])
                                ->name('edupay');

                            Route::get('/edupay/pdf', [LaporanEduPayPegawai::class, 'cetakPDF'])
                                ->name('edupay.pdf');

                            Route::get('/edupay/saldo/pdf', [LaporanEduPayPegawai::class, 'cetakSaldoPDF'])
                                ->name('edupay.saldo.pdf');
                        });


                    /*
                    |--------------------------------------------------------------------------
                    | Rekapitulasi
                    |--------------------------------------------------------------------------
                    */
                    Route::get('/rekapitulasi-keuangan-siswa', [LaporanRekapitulasiKeuanganSiswa::class, 'index'])
                        ->name('rekapitulasi-keuangan-siswa');
                });

            /*
            |--------------------------------------------------------------------------
            | Akuntansi
            |--------------------------------------------------------------------------
            */
            Route::prefix('akuntansi')
                ->name('akuntansi.')
                ->group(function () {

                    /*
                    |--------------------------------------------------------------------------
                    | Konfigurasi
                    |--------------------------------------------------------------------------
                    */
                    Route::get('/konfigurasi', function () {
                        return redirect()->route('akuntansi.konfigurasi.jurnal', request()->query(), 302);
                    })->name('konfigurasi');


                    /*
                    |--------------------------------------------------------------------------
                    | Jurnal Detail (belum berfungsi, dipertahankan untuk kompatibilitas)
                    |--------------------------------------------------------------------------
                    */
                    Route::get('/jurnal-detail', [AkuntansiJurnalDetail::class, 'index'])
                        ->name('jurnal-detail');


                    /*
                    |--------------------------------------------------------------------------
                    | Laporan
                    |--------------------------------------------------------------------------
                    */
                    Route::prefix('laporan')
                        ->name('laporan.')
                        ->group(function () {

                            /*
                            |--------------------------------------------------------------------------
                            | Redirect kompatibilitas ke modul Akuntansi
                            |--------------------------------------------------------------------------
                            */
                            Route::get('/buku-besar', function () {
                                return redirect()->route('akuntansi.laporan.buku-besar', request()->query(), 302);
                            })->name('buku-besar');

                            Route::get('/buku-besar/pdf', function () {
                                return redirect()->route('akuntansi.laporan.buku-besar.pdf', request()->query(), 302);
                            })->name('buku-besar.pdf');

                            Route::get('/jurnal-umum', function () {
                                return redirect()->route('akuntansi.jurnal.index', request()->query(), 302);
                            })->name('jurnal-umum');

                            Route::get('/jurnal-umum/pdf', function () {
                                return redirect()->route('akuntansi.jurnal.pdf', request()->query(), 302);
                            })->name('jurnal-umum.pdf');

                            Route::get('/neraca', function () {
                                return redirect()->route('akuntansi.laporan.neraca', request()->query(), 302);
                            })->name('neraca');

                            Route::get('/neraca/pdf', function () {
                                return redirect()->route('akuntansi.laporan.neraca.pdf', request()->query(), 302);
                            })->name('neraca.pdf');

                            Route::get('/pendapatan', function () {
                                return redirect()->route('akuntansi.laporan.pendapatan', request()->query(), 302);
                            })->name('pendapatan');

                            Route::get('/pendapatan/pdf', function () {
                                return redirect()->route('akuntansi.laporan.pendapatan.pdf', request()->query(), 302);
                            })->name('pendapatan.pdf');

                            Route::get('/pengeluaran', function () {
                                return redirect()->route('akuntansi.laporan.pengeluaran', request()->query(), 302);
                            })->name('pengeluaran');

                            Route::get('/pengeluaran/pdf', function () {
                                return redirect()->route('akuntansi.laporan.pengeluaran.pdf', request()->query(), 302);
                            })->name('pengeluaran.pdf');

                            Route::get('/laba-rugi', function () {
                                return redirect()->route('akuntansi.laporan.laba-rugi', request()->query(), 302);
                            })->name('laba-rugi');

                            Route::get('/laba-rugi/pdf', function () {
                                return redirect()->route('akuntansi.laporan.laba-rugi.pdf', request()->query(), 302);
                            })->name('laba-rugi.pdf');

                            Route::get('/arus-kas', function () {
                                return redirect()->route('akuntansi.laporan.arus-kas', request()->query(), 302);
                            })->name('arus-kas');

                            Route::get('/arus-kas/pdf', function () {
                                return redirect()->route('akuntansi.laporan.arus-kas.pdf', request()->query(), 302);
                            })->name('arus-kas.pdf');
                        });
                });
        });

    /*
    |--------------------------------------------------------------------------
    | Akuntansi
    |--------------------------------------------------------------------------
    */
    Route::prefix('akuntansi')
        ->name('akuntansi.')
        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | Dashboard
            |--------------------------------------------------------------------------
            */
            Route::get('/', [AkuntansiDashboard::class, 'index'])
                ->name('dashboard');

            /*
            |--------------------------------------------------------------------------
            | Kas & Bank
            |--------------------------------------------------------------------------
            */
            Route::prefix('kas-bank')
                ->name('kas-bank.')
                ->group(function () {
                    Route::get('/', [AkuntansiDaftarKasBank::class, 'index'])
                        ->name('index');

                    Route::get('/ringkasan', [AkuntansiController::class, 'ringkasanSaldo'])
                        ->name('ringkasan');

                    Route::get('/mutasi', [AkuntansiController::class, 'mutasiKasBank'])
                        ->name('mutasi');

                    Route::get('/transfer', [AkuntansiController::class, 'transferKasBank'])
                        ->name('transfer');

                    Route::get('/rekonsiliasi', [AkuntansiController::class, 'rekonsiliasiKasBank'])
                        ->name('rekonsiliasi');
                });

            /*
            |--------------------------------------------------------------------------
            | Transaksi Pendapatan & Pengeluaran
            |--------------------------------------------------------------------------
            */
            Route::get('/transaksi/pendapatan-lainnya', [TransaksiPendapatanLainnya::class, 'index'])
                ->name('transaksi.pendapatan-lainnya');

            Route::get('/transaksi/pendapatan-lainnya/pdf', [TransaksiPendapatanLainnya::class, 'cetakPDF'])
                ->name('transaksi.pendapatan-lainnya.pdf');

            Route::get('/transaksi/pengeluaran', [TransaksiPengeluaran::class, 'index'])
                ->name('transaksi.pengeluaran');

            Route::get('/transaksi/pengeluaran/pdf', [TransaksiPengeluaran::class, 'cetakPDF'])
                ->name('transaksi.pengeluaran.pdf');

            Route::get('/transaksi/pendapatan', function () {
                return redirect()->route('akuntansi.transaksi.pendapatan-lainnya', request()->query(), 302);
            })->name('transaksi.pendapatan.redirect');

            /*
            |--------------------------------------------------------------------------
            | Pengaturan (reuse modul Keuangan)
            |--------------------------------------------------------------------------
            */
            Route::get('/konfigurasi', [AkuntansiKonfigurasiJurnal::class, 'index'])
                ->name('konfigurasi.jurnal');

            /*
            |--------------------------------------------------------------------------
            | Jurnal & Buku Besar (reuse modul Keuangan)
            |--------------------------------------------------------------------------
            */
            Route::get('/jurnal', [AkuntansiLaporanJurnalUmum::class, 'index'])
                ->name('jurnal.index');

            Route::get('/jurnal/pdf', [AkuntansiLaporanJurnalUmum::class, 'cetakPDF'])
                ->name('jurnal.pdf');

            /*
            |--------------------------------------------------------------------------
            | Laporan (reuse modul Keuangan)
            |--------------------------------------------------------------------------
            */
            Route::prefix('laporan')
                ->name('laporan.')
                ->group(function () {
                    Route::get('/buku-besar', [AkuntansiLaporanBukuBesar::class, 'index'])
                        ->name('buku-besar');

                    Route::get('/buku-besar/pdf', [AkuntansiLaporanBukuBesar::class, 'cetakPDF'])
                        ->name('buku-besar.pdf');

                    Route::get('/pendapatan', [AkuntansiLaporanPendapatan::class, 'index'])
                        ->name('pendapatan');

                    Route::get('/pendapatan/pdf', [AkuntansiLaporanPendapatan::class, 'cetakPDF'])
                        ->name('pendapatan.pdf');

                    Route::get('/pengeluaran', [AkuntansiLaporanPengeluaran::class, 'index'])
                        ->name('pengeluaran');

                    Route::get('/pengeluaran/pdf', [AkuntansiLaporanPengeluaran::class, 'cetakPDF'])
                        ->name('pengeluaran.pdf');

                    Route::get('/laba-rugi', [AkuntansiLaporanLabaRugi::class, 'index'])
                        ->name('laba-rugi');

                    Route::get('/laba-rugi/pdf', [AkuntansiLaporanLabaRugi::class, 'cetakPDF'])
                        ->name('laba-rugi.pdf');

                    Route::get('/neraca', [AkuntansiLaporanNeraca::class, 'index'])
                        ->name('neraca');

                    Route::get('/neraca/pdf', [AkuntansiLaporanNeraca::class, 'cetakPDF'])
                        ->name('neraca.pdf');

                    Route::get('/arus-kas', [AkuntansiLaporanArusKas::class, 'index'])
                        ->name('arus-kas');

                    Route::get('/arus-kas/pdf', [AkuntansiLaporanArusKas::class, 'cetakPDF'])
                        ->name('arus-kas.pdf');
                });
        });

    /*
    |--------------------------------------------------------------------------
    | Kepegawaian (Demo / Static UI)
    |--------------------------------------------------------------------------
    */
    Route::prefix('kepegawaian')
        ->name('kepegawaian.')
        ->group(function () {
            Route::get('/', [KepegawaianDashboardController::class, 'index'])
                ->name('dashboard');

            /*
            |--------------------------------------------------------------------------
            | Data Master
            |--------------------------------------------------------------------------
            */
            Route::prefix('pegawai')->name('pegawai.')->group(function () {
                Route::get('/', [PegawaiController::class, 'index'])->name('index');
            });

            Route::prefix('jabatan')->name('jabatan.')->group(function () {
                Route::get('/', [MasterKepegawaianController::class, 'jabatan'])->name('index');
            });

            Route::prefix('unit-kerja')->name('unit-kerja.')->group(function () {
                Route::get('/', [MasterKepegawaianController::class, 'unitKerja'])->name('index');
            });

            Route::prefix('status')->name('status.')->group(function () {
                Route::get('/', [MasterKepegawaianController::class, 'status'])->name('index');
            });

            /*
            |--------------------------------------------------------------------------
            | Administrasi
            |--------------------------------------------------------------------------
            */
            Route::prefix('dokumen')->name('dokumen.')->group(function () {
                Route::get('/', [KepegawaianAdministrasiController::class, 'dokumen'])->name('index');
            });

            Route::prefix('riwayat')->name('riwayat.')->group(function () {
                Route::get('/', [KepegawaianAdministrasiController::class, 'riwayat'])->name('index');
            });

            Route::prefix('kontrak')->name('kontrak.')->group(function () {
                Route::get('/', [KepegawaianAdministrasiController::class, 'kontrak'])->name('index');
            });

            Route::prefix('cuti')->name('cuti.')->group(function () {
                Route::get('/', [KepegawaianAdministrasiController::class, 'cuti'])->name('index');
            });

            /*
            |--------------------------------------------------------------------------
            | Kehadiran
            |--------------------------------------------------------------------------
            */
            Route::prefix('presensi')->name('presensi.')->group(function () {
                Route::get('/', [KepegawaianPresensiController::class, 'index'])->name('index');
                Route::get('/rekap', [KepegawaianPresensiController::class, 'rekap'])->name('rekap');
            });

            /*
            |--------------------------------------------------------------------------
            | Penggajian
            |--------------------------------------------------------------------------
            */
            Route::prefix('penggajian')->name('penggajian.')->group(function () {
                Route::get('/', [KepegawaianPenggajianController::class, 'dashboard'])->name('dashboard');
                Route::get('/komponen', [KepegawaianPenggajianController::class, 'komponen'])->name('komponen');
                Route::get('/pengaturan', [KepegawaianPenggajianController::class, 'pengaturan'])->name('pengaturan');
                Route::get('/proses', [KepegawaianPenggajianController::class, 'proses'])->name('proses');
                Route::get('/riwayat', [KepegawaianPenggajianController::class, 'riwayat'])->name('riwayat');
                Route::get('/slip', [KepegawaianPenggajianController::class, 'slip'])->name('slip');
            });

            /*
            |--------------------------------------------------------------------------
            | Laporan
            |--------------------------------------------------------------------------
            */
            Route::prefix('laporan')->name('laporan.')->group(function () {
                Route::get('/pegawai', [KepegawaianLaporanController::class, 'pegawai'])->name('pegawai');
                Route::get('/presensi', [KepegawaianLaporanController::class, 'presensi'])->name('presensi');
                Route::get('/penggajian', [KepegawaianLaporanController::class, 'penggajian'])->name('penggajian');
            });
        });

});

/*
|--------------------------------------------------------------------------
| Gelar Tutur Karya - Portal Publik Orang Tua
|--------------------------------------------------------------------------
| Dapat diakses tanpa login. Konteks siswa disimpan pada session setelah
| melalui pencarian dan verifikasi ringan. Halaman admin tetap terpisah
| di bawah prefix /gelar-tutur-karya/admin dengan middleware auth + peran.
*/
Route::prefix('gelar-tutur-karya')
    ->name('gtk.public.')
    ->middleware('throttle:60,1')
    ->group(function () {
        Route::get('/', [GtkPortalController::class, 'landing'])->name('landing');
    });

Route::prefix('gelar-tutur-karya/portal')
    ->name('gtk.portal.')
    ->middleware('throttle:180,1')
    ->group(function () {
        Route::get('/', [GtkPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/pilih-jadwal', [GtkPortalController::class, 'pilih'])->name('pilih');
        Route::get('/jadwal-saya', [GtkPortalController::class, 'jadwal'])->name('jadwal');
        Route::get('/ganti-jadwal', [GtkPortalController::class, 'ganti'])->name('ganti');
        Route::get('/bukti-jadwal', [GtkPortalController::class, 'bukti'])->name('bukti');
        Route::post('/ganti-siswa', [GtkPortalController::class, 'leave'])->name('leave');
    });

/*
|--------------------------------------------------------------------------
| Gelar Tutur Karya - Admin (Demo / Static UI)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'peran:SUPERADMIN,ADMIN,KEUANGAN,PETUGAS_SPMB'])
    ->prefix('gelar-tutur-karya/admin')
    ->name('gtk.')
    ->group(function () {
        Route::get('/', [GtkController::class, 'dashboard'])->name('dashboard');
        Route::get('/kegiatan', [GtkController::class, 'kegiatan'])->name('kegiatan');
        Route::get('/periode-jenjang', [GtkController::class, 'periode'])->name('periode');
        Route::get('/sesi', [GtkController::class, 'sesi'])->name('sesi');
        Route::get('/jadwal', [GtkController::class, 'jadwal'])->name('jadwal');
        Route::get('/generator-jadwal', [GtkController::class, 'generator'])->name('generator');
        Route::get('/monitoring', [GtkController::class, 'monitoring'])->name('monitoring');
        Route::get('/pemesanan', [GtkController::class, 'pemesanan'])->name('pemesanan');
        Route::get('/riwayat', [GtkController::class, 'riwayat'])->name('riwayat');
        Route::get('/rekapitulasi', [GtkController::class, 'rekap'])->name('rekap');
        Route::get('/rekapitulasi/export', [GtkController::class, 'exportRekap'])->name('rekap.export');
        Route::get('/rekapitulasi/pdf', [GtkController::class, 'cetakRekap'])->name('rekap.pdf');
        Route::get('/laporan/jadwal-kelas', [GtkController::class, 'laporanJadwalKelas'])->name('laporan.jadwal-kelas');
        Route::get('/laporan/jadwal-kelas/pdf', [GtkController::class, 'cetakJadwalKelas'])->name('laporan.jadwal-kelas.pdf');
    });
