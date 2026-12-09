<?php

namespace Tests\Feature;

use App\Http\Livewire\Gtk\Admin\Monitoring\Statistik as MonitoringStatistik;
use App\Services\Gtk\RekapDataService;
use App\Http\Livewire\Gtk\Admin\Sesi\Detail;
use App\Http\Livewire\Gtk\Admin\Sesi\Index;
use App\Http\Livewire\Gtk\Parameter\JenjangTahunAjar as JenjangTahunAjarParameter;
use App\Http\Livewire\Gtk\Parameter\Sesi as SesiParameter;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\MiddlewarePeran;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class GelarTuturKaryaSesiIndexTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::connection('sqlite')->create('ms_tahun_ajar', function (Blueprint $table) {
            $table->bigIncrements('ms_tahun_ajar_id');
            $table->string('nama_tahun_ajar');
            $table->unsignedInteger('urutan')->nullable();
            $table->string('status');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('ms_jenjang', function (Blueprint $table) {
            $table->bigIncrements('ms_jenjang_id');
            $table->string('nama_jenjang');
            $table->unsignedInteger('urutan')->nullable();
            $table->string('status');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('ms_akses_jenjang', function (Blueprint $table) {
            $table->unsignedBigInteger('ms_pengguna_id');
            $table->unsignedBigInteger('ms_jenjang_id');
        });

        Schema::connection('sqlite')->create('gtk_kegiatan', function (Blueprint $table) {
            $table->bigIncrements('gtk_kegiatan_id');
            $table->unsignedBigInteger('ms_tahun_ajar_id');
            $table->string('nama_kegiatan');
            $table->dateTime('dibuka_pada')->nullable();
            $table->dateTime('ditutup_pada')->nullable();
            $table->string('status');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('gtk_periode_jenjang', function (Blueprint $table) {
            $table->bigIncrements('gtk_periode_jenjang_id');
            $table->unsignedBigInteger('gtk_kegiatan_id');
            $table->unsignedBigInteger('ms_jenjang_id');
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('gtk_sesi', function (Blueprint $table) {
            $table->bigIncrements('gtk_sesi_id');
            $table->unsignedBigInteger('gtk_periode_jenjang_id');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->unsignedInteger('urutan');
            $table->string('status');
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('ms_kelas', function (Blueprint $table) {
            $table->bigIncrements('ms_kelas_id');
            $table->string('nama_kelas');
            $table->unsignedBigInteger('ms_jenjang_id');
            $table->unsignedBigInteger('ms_tahun_ajar_id');
            $table->unsignedInteger('urutan')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('status')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('gtk_jadwal', function (Blueprint $table) {
            $table->bigIncrements('gtk_jadwal_id');
            $table->unsignedBigInteger('gtk_sesi_id');
            $table->unsignedBigInteger('ms_kelas_id')->nullable();
            $table->unsignedInteger('nomor_slot')->nullable();
        });

        Schema::connection('sqlite')->create('gtk_pemesanan', function (Blueprint $table) {
            $table->bigIncrements('gtk_pemesanan_id');
            $table->unsignedBigInteger('gtk_kegiatan_id')->nullable();
            $table->unsignedBigInteger('gtk_jadwal_id')->nullable();
            $table->unsignedBigInteger('ms_siswa_id');
            $table->string('status')->nullable();
        });

        Schema::connection('sqlite')->create('ms_siswa', function (Blueprint $table) {
            $table->bigIncrements('ms_siswa_id');
            $table->string('nama_siswa');
            $table->string('nisn')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('ms_penempatan_siswa', function (Blueprint $table) {
            $table->bigIncrements('ms_penempatan_siswa_id');
            $table->unsignedBigInteger('ms_siswa_id');
            $table->unsignedBigInteger('ms_kelas_id');
            $table->unsignedBigInteger('ms_tahun_ajar_id');
            $table->unsignedBigInteger('ms_jenjang_id');
            $table->softDeletes();
            $table->timestamps();
        });

        Auth::shouldReceive('id')->andReturn(1);
        Auth::shouldReceive('user')->andReturn(null);
    }

    public function test_session_list_is_filtered_by_year_and_jenjang_without_selecting_activity_first(): void
    {
        $tahunAjar = $this->createTahunAjar('2026/2027', 1);
        $tahunAjarBerikutnya = $this->createTahunAjar('2027/2028', 2);
        $jenjangPertama = $this->createJenjang('SD', 1);
        $jenjangKedua = $this->createJenjang('SMP', 2);

        $this->grantJenjang($jenjangPertama);
        $this->grantJenjang($jenjangKedua);

        $periodePertama = $this->createPeriode(
            $tahunAjar->ms_tahun_ajar_id,
            $jenjangPertama->ms_jenjang_id,
            'Kegiatan SD'
        );
        $periodeKedua = $this->createPeriode(
            $tahunAjar->ms_tahun_ajar_id,
            $jenjangKedua->ms_jenjang_id,
            'Kegiatan SMP'
        );
        $this->createPeriode(
            $tahunAjarBerikutnya->ms_tahun_ajar_id,
            $jenjangPertama->ms_jenjang_id,
            'Kegiatan Tahun Depan'
        );
        $this->createSesi($periodePertama, '2026-07-01');
        $this->createSesi($periodeKedua, '2026-07-02');

        Livewire::test(Index::class)
            ->assertSee('Kegiatan SD')
            ->assertSee('07:00')
            ->assertDontSee('Kegiatan SMP')
            ->assertDontSee('Kegiatan Tahun Depan')
            ->call('updateParameters', $jenjangKedua->ms_jenjang_id, $tahunAjar->ms_tahun_ajar_id)
            ->assertSee('Kegiatan SMP')
            ->assertDontSee('Kegiatan SD')
            ->assertDontSee('Kegiatan Tahun Depan');
    }

    public function test_gtk_parameter_emits_both_jenjang_and_year(): void
    {
        $tahunAjar = $this->createTahunAjar('2026/2027', 1);
        $jenjang = $this->createJenjang('SD', 1);
        $this->grantJenjang($jenjang);

        Livewire::test(JenjangTahunAjarParameter::class, ['showJenjang' => true])
            ->assertSet('selectedJenjang', $jenjang->ms_jenjang_id)
            ->assertSet('selectedTahunAjar', $tahunAjar->ms_tahun_ajar_id)
            ->set('selectedTahunAjar', $tahunAjar->ms_tahun_ajar_id)
            ->assertEmitted('parameterUpdated', $jenjang->ms_jenjang_id, $tahunAjar->ms_tahun_ajar_id);
    }

    public function test_gtk_sesi_parameter_shows_periode_information(): void
    {
        $tahunAjar = $this->createTahunAjar('2026/2027', 1);
        $jenjang = $this->createJenjang('SD', 1);
        $this->grantJenjang($jenjang);

        $periode = $this->createPeriode(
            $tahunAjar->ms_tahun_ajar_id,
            $jenjang->ms_jenjang_id,
            'Kegiatan SD'
        );
        $this->createSesi($periode, '2026-07-01');

        Livewire::test(SesiParameter::class)
            ->assertSee('Kegiatan SD')
            ->assertSee('1 sesi')
            ->assertSee('01 Juli 2026')
            ->call('updateParameters', $jenjang->ms_jenjang_id, $tahunAjar->ms_tahun_ajar_id)
            ->assertSee('Kegiatan SD');
    }

    public function test_sesi_page_renders_paired_filters_and_periode_information(): void
    {
        $tahunAjar = $this->createTahunAjar('2026/2027', 1);
        $jenjang = $this->createJenjang('SD', 1);
        $this->grantJenjang($jenjang);

        $periode = $this->createPeriode(
            $tahunAjar->ms_tahun_ajar_id,
            $jenjang->ms_jenjang_id,
            'Kegiatan SD'
        );
        $this->createSesi($periode, '2026-07-01');

        $this->withoutMiddleware([Authenticate::class, MiddlewarePeran::class]);

        $this->get(route('gtk.sesi'))
            ->assertOk()
            ->assertSee('Pilih Jenjang')
            ->assertSee('Pilih Tahun Ajar')
            ->assertSee('Kegiatan SD')
            ->assertSee('Pengaturan Sesi')
            ->assertSee('Tambah / Generate Sesi')
            ->assertSee('1 sesi')
            ->assertDontSee('Pilih kegiatan terlebih dahulu');
    }

    public function test_detail_shows_session_summary_and_scheduled_slots(): void
    {
        $tahunAjar = $this->createTahunAjar('2026/2027', 1);
        $tahunAjarBerikutnya = $this->createTahunAjar('2027/2028', 2);
        $jenjang = $this->createJenjang('SD', 1);
        $this->grantJenjang($jenjang);

        $periode = $this->createPeriode($tahunAjar->ms_tahun_ajar_id, $jenjang->ms_jenjang_id, 'Kegiatan SD');
        $sesi = $this->createSesi($periode, '2026-07-01');
        $kelas = $this->createKelas($tahunAjar->ms_tahun_ajar_id, $jenjang->ms_jenjang_id, 'Kelas 1');
        $this->createJadwal($sesi, $kelas, 1);

        Livewire::test(Detail::class)
            ->call('loadDetail', $sesi)
            ->assertSet('sesiId', $sesi)
            ->assertSee('Kegiatan SD')
            ->assertSee('SD')
            ->assertSee('2026/2027')
            ->assertSee('01 Juli 2026')
            ->assertSee('07:00')
            ->assertSee('08:00')
            ->assertSee('Kelas 1')
            ->assertSee('Slot 1')
            ->call('updateParameters', $jenjang->ms_jenjang_id, $tahunAjarBerikutnya->ms_tahun_ajar_id)
            ->assertSet('sesiId', null);
    }

    public function test_monitoring_statistics_count_slots_and_unplanned_classes(): void
    {
        $tahunAjar = $this->createTahunAjar('2026/2027', 1);
        $jenjang = $this->createJenjang('SD', 1);
        $this->grantJenjang($jenjang);

        $periodeId = $this->createPeriode(
            $tahunAjar->ms_tahun_ajar_id,
            $jenjang->ms_jenjang_id,
            'Kegiatan SD'
        );
        $sesiId = $this->createSesi($periodeId, '2026-07-01');
        $kelasTerjadwal = $this->createKelas($tahunAjar->ms_tahun_ajar_id, $jenjang->ms_jenjang_id, 'Kelas 1');
        $this->createKelas($tahunAjar->ms_tahun_ajar_id, $jenjang->ms_jenjang_id, 'Kelas 2');
        $this->createJadwal($sesiId, $kelasTerjadwal, 1);

        $jadwalId = DB::table('gtk_jadwal')
            ->where('gtk_sesi_id', $sesiId)
            ->value('gtk_jadwal_id');
        DB::table('gtk_pemesanan')->insert([
            'gtk_jadwal_id' => $jadwalId,
            'ms_siswa_id' => 101,
        ]);

        Livewire::test(MonitoringStatistik::class)
            ->assertViewHas('summary', function (array $summary) {
                return $summary['sessions'] === 1
                    && $summary['classes'] === 2
                    && $summary['total_kuota'] === 1
                    && $summary['booked_kuota'] === 1
                    && $summary['available_kuota'] === 0
                    && $summary['classes_without_jadwal'] === 1
                    && $summary['percentage'] === 100.0;
            });
    }

    public function test_rekap_service_aggregates_live_students_bookings_and_kuota(): void
    {
        $tahunAjar = $this->createTahunAjar('2026/2027', 1);
        $jenjang = $this->createJenjang('SD', 1);
        $kelasId = $this->createKelas($tahunAjar->ms_tahun_ajar_id, $jenjang->ms_jenjang_id, 'Kelas 1');
        $siswaId = DB::table('ms_siswa')->insertGetId([
            'nama_siswa' => 'Siswa Uji',
            'nisn' => '12345',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('ms_penempatan_siswa')->insert([
            'ms_siswa_id' => $siswaId,
            'ms_kelas_id' => $kelasId,
            'ms_tahun_ajar_id' => $tahunAjar->ms_tahun_ajar_id,
            'ms_jenjang_id' => $jenjang->ms_jenjang_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $periodeId = $this->createPeriode(
            $tahunAjar->ms_tahun_ajar_id,
            $jenjang->ms_jenjang_id,
            'Kegiatan SD'
        );
        $kegiatanId = DB::table('gtk_periode_jenjang')
            ->where('gtk_periode_jenjang_id', $periodeId)
            ->value('gtk_kegiatan_id');
        DB::table('gtk_kegiatan')->where('gtk_kegiatan_id', $kegiatanId)->update(['status' => 'AKTIF']);
        $sesiId = $this->createSesi($periodeId, '2026-07-01');
        $this->createJadwal($sesiId, $kelasId, 1);
        $jadwalId = DB::table('gtk_jadwal')
            ->where('gtk_sesi_id', $sesiId)
            ->value('gtk_jadwal_id');
        DB::table('gtk_pemesanan')->insert([
            'gtk_kegiatan_id' => $kegiatanId,
            'gtk_jadwal_id' => $jadwalId,
            'ms_siswa_id' => $siswaId,
            'status' => 'AKTIF',
        ]);

        $service = app(RekapDataService::class);
        $summary = $service->summary($jenjang->ms_jenjang_id, $tahunAjar->ms_tahun_ajar_id);
        $classes = $service->perKelas($jenjang->ms_jenjang_id, $tahunAjar->ms_tahun_ajar_id);

        $this->assertSame(1, $summary['total_siswa']);
        $this->assertSame(1, $summary['sudah_memilih']);
        $this->assertSame(1, $summary['kuota_terisi']);
        $this->assertSame(0, $summary['kuota_tersedia']);
        $this->assertSame('Kelas 1', $classes[0]['kelas_nama']);
        $this->assertSame(1, $classes[0]['total_siswa']);
        $this->assertSame(1, $classes[0]['sudah_memilih']);
    }

    public function test_rekap_page_renders_split_livewire_sections_with_shared_parameters(): void
    {
        $this->createTahunAjar('2026/2027', 1);
        $jenjang = $this->createJenjang('SD', 1);
        $this->grantJenjang($jenjang);
        $this->withoutMiddleware([Authenticate::class, MiddlewarePeran::class]);

        $this->get(route('gtk.rekap'))
            ->assertOk()
            ->assertSee('Rekapitulasi Gelar Tutur Karya')
            ->assertSee('SISWA SASARAN')
            ->assertSee('Rekap per Jenjang')
            ->assertSee('Rekap per Tanggal')
            ->assertSee('Rekap per Kelas')
            ->assertSee('Siswa Sudah Memilih')
            ->assertSee('Kuota Tersedia');
    }

    private function createTahunAjar(string $nama, int $urutan): object
    {
        $id = DB::table('ms_tahun_ajar')->insertGetId([
            'nama_tahun_ajar' => $nama,
            'urutan' => $urutan,
            'status' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return (object) ['ms_tahun_ajar_id' => $id];
    }

    private function createJenjang(string $nama, int $urutan): object
    {
        $id = DB::table('ms_jenjang')->insertGetId([
            'nama_jenjang' => $nama,
            'urutan' => $urutan,
            'status' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return (object) ['ms_jenjang_id' => $id];
    }

    private function grantJenjang(object $jenjang): void
    {
        DB::table('ms_akses_jenjang')->insert([
            'ms_pengguna_id' => 1,
            'ms_jenjang_id' => $jenjang->ms_jenjang_id,
        ]);
    }

    private function createPeriode(int $tahunAjarId, int $jenjangId, string $namaKegiatan): int
    {
        $kegiatanId = DB::table('gtk_kegiatan')->insertGetId([
            'ms_tahun_ajar_id' => $tahunAjarId,
            'nama_kegiatan' => $namaKegiatan,
            'status' => 'DRAFT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('gtk_periode_jenjang')->insertGetId([
            'gtk_kegiatan_id' => $kegiatanId,
            'ms_jenjang_id' => $jenjangId,
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2026-07-03',
            'status' => 'AKTIF',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createSesi(int $periodeId, string $tanggal): int
    {
        return DB::table('gtk_sesi')->insertGetId([
            'gtk_periode_jenjang_id' => $periodeId,
            'tanggal' => $tanggal,
            'jam_mulai' => '07:00:00',
            'jam_selesai' => '08:00:00',
            'urutan' => 1,
            'status' => 'AKTIF',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createKelas(int $tahunAjarId, int $jenjangId, string $nama): int
    {
        return DB::table('ms_kelas')->insertGetId([
            'nama_kelas' => $nama,
            'ms_jenjang_id' => $jenjangId,
            'ms_tahun_ajar_id' => $tahunAjarId,
            'urutan' => 1,
            'status' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createJadwal(int $sesiId, int $kelasId, int $nomorSlot): void
    {
        DB::table('gtk_jadwal')->insert([
            'gtk_sesi_id' => $sesiId,
            'ms_kelas_id' => $kelasId,
            'nomor_slot' => $nomorSlot,
        ]);
    }
}
