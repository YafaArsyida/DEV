<?php

namespace Tests\Feature;

use App\Http\Livewire\Gtk\Admin\PeriodeJenjang\Detail;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class GelarTuturKaryaPeriodeJenjangDetailTest extends TestCase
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
    }

    public function test_detail_is_scoped_to_selected_year_and_shows_summary(): void
    {
        $tahunAjar = $this->createTahunAjar('2026/2027', 1);
        $tahunAjarBerikutnya = $this->createTahunAjar('2027/2028', 2);
        $jenjang = $this->createJenjang('SD', 1);

        $periodeId = $this->createPeriode($tahunAjar->ms_tahun_ajar_id, $jenjang->ms_jenjang_id, 'Kegiatan SD');
        $this->createSesi($periodeId, '2026-07-01');
        $this->createSesi($periodeId, '2026-07-02');
        $this->createKelas($tahunAjar->ms_tahun_ajar_id, $jenjang->ms_jenjang_id, 'Kelas 1');

        Livewire::test(Detail::class)
            ->call('loadDetail', $periodeId)
            ->assertSet('periodeId', $periodeId)
            ->assertSee('Kegiatan SD')
            ->assertSee('2026/2027')
            ->assertSee('01 Juli 2026')
            ->assertSee('03 Juli 2026')
            ->assertSee('Sesi')
            ->assertSee('Kelas')
            ->call('updateParameters', null, $tahunAjarBerikutnya->ms_tahun_ajar_id)
            ->assertSet('periodeId', null);
    }

    public function test_detail_rejects_periode_outside_selected_year(): void
    {
        $tahunAjar = $this->createTahunAjar('2026/2027', 1);
        $tahunAjarBerikutnya = $this->createTahunAjar('2027/2028', 2);
        $jenjang = $this->createJenjang('SD', 1);

        $periodeLain = $this->createPeriode(
            $tahunAjarBerikutnya->ms_tahun_ajar_id,
            $jenjang->ms_jenjang_id,
            'Kegiatan Tahun Depan'
        );

        Livewire::test(Detail::class)
            ->call('loadDetail', $periodeLain)
            ->assertSet('periodeId', null)
            ->assertDontSee('Kegiatan Tahun Depan');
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

    private function createSesi(int $periodeId, string $tanggal): void
    {
        DB::table('gtk_sesi')->insert([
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

    private function createKelas(int $tahunAjarId, int $jenjangId, string $nama): void
    {
        DB::table('ms_kelas')->insert([
            'nama_kelas' => $nama,
            'ms_jenjang_id' => $jenjangId,
            'ms_tahun_ajar_id' => $tahunAjarId,
            'urutan' => 1,
            'status' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
