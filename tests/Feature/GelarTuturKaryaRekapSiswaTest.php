<?php

namespace Tests\Feature;

use App\Http\Livewire\Gtk\Admin\Rekap\DaftarSiswa;
use App\Models\User;
use App\Services\Gtk\RekapDataService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class GelarTuturKaryaRekapSiswaTest extends TestCase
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

    public function test_students_can_be_filtered_by_class_and_search(): void
    {
        $user = $this->seedReportData();
        $this->actingAs($user);

        $service = app(RekapDataService::class);

        $all = $service->students(1, 1);
        $this->assertCount(1, $all['selected']);
        $this->assertCount(2, $all['unselected']);

        $kelasSatu = $service->filterStudentRows($all['unselected'], 1);
        $this->assertCount(1, $kelasSatu);
        $this->assertSame('Siswa Tiga', $kelasSatu[0]['nama']);

        $search = $service->filterStudentRows($all['unselected'], null, 'Dua');
        $this->assertCount(1, $search);
        $this->assertSame('Siswa Dua', $search[0]['nama']);

        $report = $service->studentsReport(1, 1, 'unselected', 1, 'Tiga');
        $this->assertSame('Kelas 1A', $report['kelas']);
        $this->assertSame('Tiga', $report['pencarian']);
        $this->assertSame('Belum Memilih', $report['status_label']);
        $this->assertSame(1, $report['summary']['total']);
        $this->assertSame('Siswa Tiga', $report['rows'][0]['nama']);
    }

    public function test_livewire_rekap_filters_each_card_and_emits_pdf_tab(): void
    {
        $user = $this->seedReportData();
        $this->actingAs($user);

        Livewire::test(DaftarSiswa::class)
            ->assertSee('Siswa Sudah Memilih')
            ->assertSee('Siswa Belum Memilih')
            ->assertSee('Cetak PDF')
            ->assertSee('Siswa Satu')
            ->assertSee('Siswa Dua')
            ->assertSee('Siswa Tiga')
            ->set('unselectedKelas', '1')
            ->assertSee('Siswa Tiga')
            ->assertDontSee('Siswa Dua')
            ->set('unselectedSearch', 'Tiga')
            ->assertSee('Siswa Tiga')
            ->set('selectedKelas', '1')
            ->set('selectedSearch', 'Satu')
            ->assertSee('Siswa Satu')
            ->call('unduhLaporan', 'unselected')
            ->assertEmitted('openNewTab')
            ->call('unduhLaporan', 'selected')
            ->assertEmitted('openNewTab');
    }

    public function test_rekap_pdf_can_be_generated(): void
    {
        $user = $this->seedReportData();
        $this->actingAs($user);

        $response = $this->get(route('gtk.rekap.pdf', [
            'jenjang' => 1,
            'tahun_ajar' => 1,
            'status' => 'unselected',
            'kelas' => 1,
            'search' => 'Tiga',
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
            'tanggal_selesai' => '2026-12-01',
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

        foreach ([1 => 'Kelas 1A', 2 => 'Kelas 1B'] as $kelasId => $namaKelas) {
            DB::table('ms_kelas')->insert([
                'ms_kelas_id' => $kelasId,
                'nama_kelas' => $namaKelas,
                'ms_jenjang_id' => 1,
                'ms_tahun_ajar_id' => 1,
                'urutan' => $kelasId,
                'status' => 'Aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('gtk_jadwal')->insert([
                'gtk_jadwal_id' => $kelasId,
                'gtk_sesi_id' => 1,
                'ms_kelas_id' => $kelasId,
                'nomor_slot' => $kelasId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach ([1 => [1, 'Siswa Satu', '0001'], 2 => [2, 'Siswa Dua', '0002'], 3 => [1, 'Siswa Tiga', '0003']] as $siswaId => [$kelasId, $nama, $nisn]) {
            DB::table('ms_siswa')->insert([
                'ms_siswa_id' => $siswaId,
                'nama_siswa' => $nama,
                'nisn' => $nisn,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('ms_penempatan_siswa')->insert([
                'ms_siswa_id' => $siswaId,
                'ms_kelas_id' => $kelasId,
                'ms_tahun_ajar_id' => 1,
                'ms_jenjang_id' => 1,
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

        return $user;
    }
}
