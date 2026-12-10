<?php

namespace Tests\Feature;

use App\Http\Livewire\Gtk\Public\StudentSearch;
use App\Http\Livewire\Gtk\Portal\PilihJadwal;
use App\Models\GelarTuturKarya\Jadwal;
use App\Models\GelarTuturKarya\Kegiatan;
use App\Models\GelarTuturKarya\Pemesanan;
use App\Models\GelarTuturKarya\PeriodeJenjang;
use App\Models\GelarTuturKarya\Sesi;
use App\Models\Jenjang;
use App\Models\Kelas;
use App\Models\PenempatanSiswa;
use App\Models\Siswa;
use App\Models\TahunAjar;
use App\Services\Gtk\GtkPublicPortalService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class GelarTuturKaryaPublicPortalTest extends TestCase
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
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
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

        Schema::connection('sqlite')->create('gtk_riwayat_pemesanan', function (Blueprint $table) {
            $table->bigIncrements('gtk_riwayat_pemesanan_id');
            $table->unsignedBigInteger('gtk_pemesanan_id');
            $table->unsignedBigInteger('gtk_jadwal_lama_id')->nullable();
            $table->unsignedBigInteger('gtk_jadwal_baru_id')->nullable();
            $table->string('aksi');
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->dateTime('created_at');
        });
    }

    public function test_parent_can_find_and_select_an_active_student_without_demo_verification(): void
    {
        $data = $this->createActiveStudent();

        $landing = app(GtkPublicPortalService::class)->landingData();

        $this->assertSame(1, $landing['stats']['total_siswa']);
        $this->assertSame('Gelar Tutur Karya', $landing['kegiatan']['nama']);
        $this->assertSame('Kelas 1A', $landing['jenjang'][0]['nama']);
        $this->assertSame('Kelas 1A', app(GtkPublicPortalService::class)->kelasOptions(
            (string) $data['student']->ms_penempatan_siswa()->firstOrFail()->ms_jenjang_id
        )[0]['nama']);

        $this->get(route('gtk.public.landing'))
            ->assertOk()
            ->assertSee('Portal orang tua')
            ->assertSee('Gelar Tutur Karya');

        Livewire::test(StudentSearch::class)
            ->set('search', 'Siswa Uji')
            ->assertSee('Pilih')
            ->call('selectStudent', (string) $data['student']->ms_siswa_id)
            ->assertRedirect(route('gtk.portal.dashboard'));

        $this->assertSame(
            (string) $data['student']->ms_siswa_id,
            session(GtkPublicPortalService::STUDENT_SESSION_KEY)
        );
    }

    public function test_parent_can_book_and_change_a_real_schedule(): void
    {
        $data = $this->createActiveStudent();
        $portal = app(GtkPublicPortalService::class);
        $context = $portal->studentContext($data['student']->ms_siswa_id);

        $this->assertNotNull($context);
        $this->assertTrue($portal->createBooking(
            (string) $data['student']->ms_siswa_id,
            $data['firstSchedule']->gtk_jadwal_id
        )['ok']);

        $this->assertSame(1, Pemesanan::query()->where('status', 'AKTIF')->count());
        $this->assertSame('terisi', $portal->slotForStudent($context, $data['firstSchedule']->gtk_jadwal_id)['status_key']);

        session([GtkPublicPortalService::STUDENT_SESSION_KEY => (string) $data['student']->ms_siswa_id]);
        Livewire::test(PilihJadwal::class)
            ->assertSee('Sudah Memilih Jadwal')
            ->assertSee('Ganti Jadwal');

        $this->assertTrue($portal->changeBooking(
            (string) $data['student']->ms_siswa_id,
            $data['secondSchedule']->gtk_jadwal_id
        )['ok']);

        $booking = $portal->bookingForStudent((string) $data['student']->ms_siswa_id);
        $this->assertSame((string) $data['secondSchedule']->gtk_jadwal_id, $booking['slot_id']);
        $this->assertDatabaseHas('gtk_riwayat_pemesanan', [
            'aksi' => 'PINDAH',
            'gtk_jadwal_lama_id' => $data['firstSchedule']->gtk_jadwal_id,
            'gtk_jadwal_baru_id' => $data['secondSchedule']->gtk_jadwal_id,
        ]);
    }

    private function createActiveStudent(): array
    {
        $year = TahunAjar::query()->create([
            'nama_tahun_ajar' => '2026/2027',
            'urutan' => 1,
            'status' => 'Aktif',
        ]);
        $jenjang = Jenjang::query()->create([
            'nama_jenjang' => 'Kelas 1A',
            'urutan' => 1,
            'status' => 'Aktif',
        ]);
        $activity = Kegiatan::query()->create([
            'ms_tahun_ajar_id' => $year->ms_tahun_ajar_id,
            'nama_kegiatan' => 'Gelar Tutur Karya',
            'status' => 'AKTIF',
        ]);
        $period = PeriodeJenjang::query()->create([
            'gtk_kegiatan_id' => $activity->gtk_kegiatan_id,
            'ms_jenjang_id' => $jenjang->ms_jenjang_id,
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2026-12-01',
            'status' => 'AKTIF',
        ]);
        $class = Kelas::query()->create([
            'nama_kelas' => 'Kelas 1A',
            'ms_jenjang_id' => $jenjang->ms_jenjang_id,
            'ms_tahun_ajar_id' => $year->ms_tahun_ajar_id,
            'status' => 'Aktif',
        ]);
        $student = Siswa::query()->create([
            'nama_siswa' => 'Siswa Uji',
            'nisn' => '1234567890',
        ]);
        PenempatanSiswa::query()->create([
            'ms_siswa_id' => $student->ms_siswa_id,
            'ms_kelas_id' => $class->ms_kelas_id,
            'ms_tahun_ajar_id' => $year->ms_tahun_ajar_id,
            'ms_jenjang_id' => $jenjang->ms_jenjang_id,
        ]);
        $session = Sesi::query()->create([
            'gtk_periode_jenjang_id' => $period->gtk_periode_jenjang_id,
            'tanggal' => '2026-12-01',
            'jam_mulai' => '07:00',
            'jam_selesai' => '08:00',
            'urutan' => 1,
            'status' => 'AKTIF',
        ]);
        $firstScheduleId = DB::table('gtk_jadwal')->insertGetId([
            'gtk_sesi_id' => $session->gtk_sesi_id,
            'ms_kelas_id' => $class->ms_kelas_id,
            'nomor_slot' => 1,
        ]);
        $secondScheduleId = DB::table('gtk_jadwal')->insertGetId([
            'gtk_sesi_id' => $session->gtk_sesi_id,
            'ms_kelas_id' => $class->ms_kelas_id,
            'nomor_slot' => 2,
        ]);
        $firstSchedule = Jadwal::query()->findOrFail($firstScheduleId);
        $secondSchedule = Jadwal::query()->findOrFail($secondScheduleId);

        return compact('student', 'firstSchedule', 'secondSchedule');
    }
}
