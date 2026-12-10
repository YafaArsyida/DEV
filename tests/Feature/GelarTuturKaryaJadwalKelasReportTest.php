<?php

namespace Tests\Feature;

use App\Http\Livewire\Gtk\Admin\LaporanJadwal\Index;
use App\Models\User;
use App\Services\Gtk\JadwalKelasReportService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class GelarTuturKaryaJadwalKelasReportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::connection('sqlite')->create('ms_akses_jenjang', function (Blueprint $table) {
            $table->unsignedBigInteger('ms_pengguna_id');
            $table->unsignedBigInteger('ms_jenjang_id');
        });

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

        Schema::connection('sqlite')->create('gtk_kegiatan', function (Blueprint $table) {
            $table->bigIncrements('gtk_kegiatan_id');
            $table->unsignedBigInteger('ms_tahun_ajar_id');
            $table->string('nama_kegiatan');
            $table->string('status');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('gtk_periode_jenjang', function (Blueprint $table) {
            $table->bigIncrements('gtk_periode_jenjang_id');
            $table->unsignedBigInteger('gtk_kegiatan_id');
            $table->unsignedBigInteger('ms_jenjang_id');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('status');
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
            $table->string('status');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('ms_siswa', function (Blueprint $table) {
            $table->bigIncrements('ms_siswa_id');
            $table->string('nama_siswa');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('gtk_jadwal', function (Blueprint $table) {
            $table->bigIncrements('gtk_jadwal_id');
            $table->unsignedBigInteger('gtk_sesi_id');
            $table->unsignedBigInteger('ms_kelas_id');
            $table->unsignedInteger('nomor_slot');
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('gtk_pemesanan', function (Blueprint $table) {
            $table->bigIncrements('gtk_pemesanan_id');
            $table->unsignedBigInteger('gtk_kegiatan_id');
            $table->unsignedBigInteger('gtk_jadwal_id')->nullable();
            $table->unsignedBigInteger('ms_siswa_id');
            $table->string('status');
            $table->dateTime('dipesan_pada')->nullable();
            $table->timestamps();
        });
    }

    public function test_report_lists_sessions_and_quota_status_per_class(): void
    {
        $user = $this->seedReportData();
        $this->actingAs($user);

        $service = app(JadwalKelasReportService::class);
        $data = $service->getData(1, 1, 1);

        $this->assertSame('Kelas 1A', $data['kelas']);
        $this->assertSame(3, $data['summary']['total']);
        $this->assertSame(1, $data['summary']['terisi']);
        $this->assertSame(1, $data['summary']['tersedia']);
        $this->assertSame(1, $data['summary']['belum_dibuat']);

        $this->assertArrayNotHasKey('nomor_slot', $data['rows'][0]);
        $this->assertSame('Siswa 1', $data['rows'][0]['siswa_nama']);
        $this->assertSame('Terisi', $data['rows'][0]['status_label']);
        $this->assertSame('Tersedia', $data['rows'][1]['status_label']);
        $this->assertSame('Belum Dibuat', $data['rows'][2]['status_label']);

        $hariKedua = $service->getData(1, 1, 1, '2026-12-02');
        $this->assertCount(1, $hariKedua['rows']);
        $this->assertSame('Tersedia', $hariKedua['rows'][0]['status_label']);

        $hariKetiga = $service->getData(1, 1, 1, '2026-12-03');
        $this->assertCount(1, $hariKetiga['rows']);
        $this->assertSame('Belum Dibuat', $hariKetiga['rows'][0]['status_label']);

        $tersedia = $service->getData(1, 1, 1, null, 'tersedia');
        $this->assertCount(1, $tersedia['rows']);
        $this->assertSame(1, $tersedia['summary']['tersedia']);

        $this->assertCount(3, $service->dayOptions(1, 1));
    }

    public function test_livewire_report_renders_selected_class_schedule(): void
    {
        $user = $this->seedReportData();
        $this->actingAs($user);

        Livewire::test(Index::class)
            ->assertSee('Laporan Jadwal per Kelas')
            ->assertSee('Kelas 1A')
            ->assertSee('Hari')
            ->assertDontSee('Slot')
            ->assertSee('Siswa 1')
            ->assertSee('Belum Dibuat')
            ->set('filterHari', '2026-12-02')
            ->assertSee('Tersedia')
            ->assertDontSee('Siswa 1')
            ->call('unduhLaporan')
            ->assertEmitted('openNewTab');
    }

    public function test_report_page_renders(): void
    {
        $user = $this->seedReportData();
        $this->actingAs($user);

        $this->get(route('gtk.laporan.jadwal-kelas'))
            ->assertOk()
            ->assertSee('Laporan Jadwal per Kelas')
            ->assertSee('Jadwal per Kelas');
    }

    public function test_report_pdf_can_be_generated(): void
    {
        $user = $this->seedReportData();
        $this->actingAs($user);

        $response = $this->get(route('gtk.laporan.jadwal-kelas.pdf', [
            'jenjang' => 1,
            'tahun_ajar' => 1,
            'kelas' => 1,
            'tanggal' => '2026-12-02',
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    private function seedReportData(): User
    {
        $user = new User;
        $user->ms_pengguna_id = 1;
        $user->peran = 'ADMIN';

        $now = now()->toDateTimeString();

        DB::table('ms_tahun_ajar')->insert([
            'ms_tahun_ajar_id' => 1,
            'nama_tahun_ajar' => '2026/2027',
            'urutan' => 1,
            'status' => 'Aktif',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('ms_jenjang')->insert([
            'ms_jenjang_id' => 1,
            'nama_jenjang' => 'TK A',
            'urutan' => 1,
            'status' => 'Aktif',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('ms_akses_jenjang')->insert([
            'ms_pengguna_id' => 1,
            'ms_jenjang_id' => 1,
        ]);

        DB::table('gtk_kegiatan')->insert([
            'gtk_kegiatan_id' => 1,
            'ms_tahun_ajar_id' => 1,
            'nama_kegiatan' => 'Gelar Tutur Karya',
            'status' => 'AKTIF',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('gtk_periode_jenjang')->insert([
            'gtk_periode_jenjang_id' => 1,
            'gtk_kegiatan_id' => 1,
            'ms_jenjang_id' => 1,
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2026-12-03',
            'status' => 'AKTIF',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        foreach ([1, 2, 3] as $sessionId) {
            DB::table('gtk_sesi')->insert([
                'gtk_sesi_id' => $sessionId,
                'gtk_periode_jenjang_id' => 1,
                'tanggal' => '2026-12-0'.$sessionId,
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '09:00:00',
                'urutan' => $sessionId,
                'status' => 'AKTIF',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        DB::table('ms_kelas')->insert([
            'ms_kelas_id' => 1,
            'nama_kelas' => 'Kelas 1A',
            'ms_jenjang_id' => 1,
            'ms_tahun_ajar_id' => 1,
            'urutan' => 1,
            'status' => 'Aktif',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('ms_siswa')->insert([
            'ms_siswa_id' => 1,
            'nama_siswa' => 'Siswa 1',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('gtk_jadwal')->insert([
            'gtk_jadwal_id' => 1,
            'gtk_sesi_id' => 1,
            'ms_kelas_id' => 1,
            'nomor_slot' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('gtk_jadwal')->insert([
            'gtk_jadwal_id' => 2,
            'gtk_sesi_id' => 2,
            'ms_kelas_id' => 1,
            'nomor_slot' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('gtk_pemesanan')->insert([
            'gtk_kegiatan_id' => 1,
            'gtk_jadwal_id' => 1,
            'ms_siswa_id' => 1,
            'status' => 'AKTIF',
            'dipesan_pada' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return $user;
    }
}
