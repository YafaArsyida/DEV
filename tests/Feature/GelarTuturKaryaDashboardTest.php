<?php

namespace Tests\Feature;

use App\Http\Livewire\Gtk\Admin\Dashboard\JadwalTerdekat;
use App\Http\Livewire\Gtk\Admin\Dashboard\PemesananTerbaru;
use App\Http\Livewire\Gtk\Admin\Dashboard\PerTanggal;
use App\Http\Livewire\Gtk\Admin\Dashboard\Ringkasan;
use App\Models\User;
use App\Services\Gtk\GtkDashboardService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class GelarTuturKaryaDashboardTest extends TestCase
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
            $table->text('deskripsi')->nullable();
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

    public function test_dashboard_summarises_live_gtk_data(): void
    {
        $user = new User;
        $user->ms_pengguna_id = 1;
        $this->actingAs($user);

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
            'tanggal_selesai' => '2026-12-02',
            'status' => 'AKTIF',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('gtk_sesi')->insert([
            'gtk_sesi_id' => 1,
            'gtk_periode_jenjang_id' => 1,
            'tanggal' => '2026-12-01',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '09:00:00',
            'urutan' => 1,
            'status' => 'AKTIF',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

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

        foreach ([1, 2] as $studentId) {
            DB::table('ms_siswa')->insert([
                'ms_siswa_id' => $studentId,
                'nama_siswa' => 'Siswa '.$studentId,
                'nisn' => '000'.$studentId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('ms_penempatan_siswa')->insert([
                'ms_siswa_id' => $studentId,
                'ms_kelas_id' => 1,
                'ms_tahun_ajar_id' => 1,
                'ms_jenjang_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach ([1, 2] as $slot) {
            DB::table('gtk_jadwal')->insert([
                'gtk_jadwal_id' => $slot,
                'gtk_sesi_id' => 1,
                'ms_kelas_id' => 1,
                'nomor_slot' => $slot,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        DB::table('gtk_pemesanan')->insert([
            'gtk_kegiatan_id' => 1,
            'gtk_jadwal_id' => 1,
            'ms_siswa_id' => 1,
            'status' => 'AKTIF',
            'dipesan_pada' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $service = app(GtkDashboardService::class);

        $summary = $service->summary(1, 1);
        $this->assertSame(2, $summary['total_siswa']);
        $this->assertSame(1, $summary['sudah_memilih']);
        $this->assertSame(1, $summary['belum_memilih']);
        $this->assertSame(2, $summary['total_kuota']);
        $this->assertSame(1, $summary['kuota_terisi']);
        $this->assertSame(1, $summary['kuota_tersedia']);
        $this->assertSame(50.0, $summary['persentase']);

        $perTanggal = $service->perTanggal(1, 1);
        $this->assertCount(1, $perTanggal);
        $this->assertSame(2, $perTanggal[0]['total_kuota']);
        $this->assertSame(1, $perTanggal[0]['kuota_terisi']);

        $recent = $service->recentBookings(1, 1);
        $this->assertCount(1, $recent);
        $this->assertSame('Siswa 1', $recent[0]['siswa_nama']);

        $upcoming = $service->upcomingSchedules(1, 1);
        $this->assertCount(1, $upcoming);
        $this->assertSame('Kelas 1A', $upcoming[0]['kelas_nama']);
        $this->assertSame('Sesi 1', $upcoming[0]['sesi_nama']);

        Livewire::test(Ringkasan::class)
            ->assertSee('SISWA SASARAN')
            ->assertSee('SUDAH MEMILIH')
            ->assertSee('BELUM MEMILIH')
            ->assertSee('KETERISIAN KUOTA');

        Livewire::test(PerTanggal::class)
            ->assertSee('Keterisian per Tanggal')
            ->assertSee('gtkDashboardPerTanggal', false);

        Livewire::test(PemesananTerbaru::class)
            ->assertSee('Pemesanan Terbaru')
            ->assertSee('Siswa 1');

        Livewire::test(JadwalTerdekat::class)
            ->assertSee('Jadwal Terdekat')
            ->assertSee('Kelas 1A')
            ->assertSee('Sesi 1');
    }
}
