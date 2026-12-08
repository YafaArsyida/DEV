<?php

namespace Tests\Feature;

use App\Http\Livewire\Gtk\Admin\Kegiatan\Create;
use App\Http\Livewire\Gtk\Admin\Kegiatan\Delete;
use App\Http\Livewire\Gtk\Admin\Kegiatan\Detail;
use App\Http\Livewire\Gtk\Admin\Kegiatan\Index;
use App\Http\Livewire\Gtk\Admin\Kegiatan\Update;
use App\Http\Livewire\Gtk\Parameter\TahunAjar as TahunAjarParameter;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\MiddlewarePeran;
use App\Models\GelarTuturKarya\Kegiatan;
use App\Models\TahunAjar;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class GelarTuturKaryaKegiatanTest extends TestCase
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

        Schema::connection('sqlite')->create('gtk_kegiatan', function (Blueprint $table) {
            $table->bigIncrements('gtk_kegiatan_id');
            $table->unsignedBigInteger('ms_tahun_ajar_id');
            $table->string('nama_kegiatan', 150);
            $table->text('deskripsi')->nullable();
            $table->dateTime('dibuka_pada')->nullable();
            $table->dateTime('ditutup_pada')->nullable();
            $table->string('status', 20)->default('DRAFT');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('gtk_periode_jenjang', function (Blueprint $table) {
            $table->bigIncrements('gtk_periode_jenjang_id');
            $table->unsignedBigInteger('gtk_kegiatan_id');
        });

        Schema::connection('sqlite')->create('gtk_pemesanan', function (Blueprint $table) {
            $table->bigIncrements('gtk_pemesanan_id');
            $table->unsignedBigInteger('gtk_kegiatan_id');
        });
    }

    public function test_create_update_and_date_validation_use_selected_year(): void
    {
        $tahunAjar = $this->createTahunAjar('2026/2027', 1);
        $tahunAjarBerikutnya = $this->createTahunAjar('2027/2028', 2);

        $create = Livewire::test(Create::class)
            ->set('form.nama_kegiatan', 'GTK Semester Ganjil')
            ->set('form.ms_tahun_ajar_id', $tahunAjarBerikutnya->ms_tahun_ajar_id)
            ->set('form.dibuka_pada', '2026-11-15T08:00')
            ->set('form.ditutup_pada', '2026-11-15T07:59')
            ->call('save')
            ->assertHasErrors(['form.ditutup_pada']);

        $create
            ->set('form.ditutup_pada', '2026-11-15T09:00')
            ->call('save')
            ->assertHasNoErrors();

        $kegiatan = Kegiatan::query()->firstOrFail();
        $this->assertSame($tahunAjar->ms_tahun_ajar_id, $kegiatan->ms_tahun_ajar_id);
        $this->assertSame('DRAFT', $kegiatan->status);

        Livewire::test(Update::class)
            ->call('loadData', $kegiatan->gtk_kegiatan_id)
            ->set('form.nama_kegiatan', 'GTK Semester Genap')
            ->call('updateKegiatan')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('gtk_kegiatan', [
            'gtk_kegiatan_id' => $kegiatan->gtk_kegiatan_id,
            'ms_tahun_ajar_id' => $tahunAjar->ms_tahun_ajar_id,
            'nama_kegiatan' => 'GTK Semester Genap',
        ]);
    }

    public function test_route_renders_split_crud_components_and_year_parameter(): void
    {
        $this->createTahunAjar('2026/2027', 1);
        $this->withoutMiddleware([Authenticate::class, MiddlewarePeran::class]);

        $this->get(route('gtk.kegiatan'))
            ->assertOk()
            ->assertSee('GTK Kegiatan')
            ->assertSee('Kegiatan Gelar Tutur Karya')
            ->assertSee('2026/2027')
            ->assertSee('Nama Kegiatan');
    }

    public function test_year_parameter_filters_search_and_pagination(): void
    {
        $tahunAjarPertama = $this->createTahunAjar('2026/2027', 1);
        $tahunAjarKedua = $this->createTahunAjar('2027/2028', 2);

        foreach (range(1, 11) as $number) {
            $this->createKegiatan($tahunAjarPertama, 'Kegiatan '.$number);
        }

        $kegiatanTahunKedua = $this->createKegiatan($tahunAjarKedua, 'Kegiatan Tahun Kedua');

        Livewire::test(TahunAjarParameter::class)
            ->assertSet('selectedTahunAjar', $tahunAjarPertama->ms_tahun_ajar_id)
            ->set('selectedTahunAjar', $tahunAjarKedua->ms_tahun_ajar_id)
            ->assertEmitted('parameterUpdated', null, $tahunAjarKedua->ms_tahun_ajar_id);

        $component = Livewire::test(Index::class)
            ->assertSee('Kegiatan 11')
            ->assertDontSee('Kegiatan Tahun Kedua')
            ->assertSee('btn-soft-primary btn-sm rounded-pill px-3')
            ->assertSee('ri-mark-pen-line')
            ->call('gotoPage', 2)
            ->assertSee('Kegiatan 1')
            ->assertDontSee('Kegiatan 11')
            ->call('updateParameters', null, $tahunAjarKedua->ms_tahun_ajar_id)
            ->assertSee('Kegiatan Tahun Kedua')
            ->assertDontSee('Kegiatan 11')
            ->set('search', 'Kegiatan Tahun Kedua')
            ->assertSee('Kegiatan Tahun Kedua')
            ->set('search', '')
            ->call('updateParameters', null, $tahunAjarPertama->ms_tahun_ajar_id)
            ->assertDontSee('Kegiatan Tahun Kedua')
            ->assertSee('Kegiatan 11');

        $component->call('updateParameters', null, $tahunAjarPertama->ms_tahun_ajar_id);
        Livewire::test(Update::class)
            ->call('loadData', $kegiatanTahunKedua->gtk_kegiatan_id)
            ->assertSet('kegiatanId', null);
    }

    public function test_details_are_scoped_and_delete_checks_both_relationships(): void
    {
        $tahunAjar = $this->createTahunAjar('2026/2027', 1);
        $linkedActivity = $this->createKegiatan($tahunAjar, 'Kegiatan Berperiode');
        $bookedActivity = $this->createKegiatan($tahunAjar, 'Kegiatan Dipesan');
        $freeActivity = $this->createKegiatan($tahunAjar, 'Kegiatan Tanpa Relasi');

        DB::table('gtk_periode_jenjang')->insert([
            'gtk_kegiatan_id' => $linkedActivity->gtk_kegiatan_id,
        ]);
        DB::table('gtk_pemesanan')->insert([
            'gtk_kegiatan_id' => $bookedActivity->gtk_kegiatan_id,
        ]);

        Livewire::test(Detail::class)
            ->call('loadDetail', $linkedActivity->gtk_kegiatan_id)
            ->assertSee('Kegiatan Berperiode');

        foreach ([$linkedActivity, $bookedActivity] as $activity) {
            Livewire::test(Delete::class)
                ->call('confirmDelete', $activity->gtk_kegiatan_id)
                ->call('deleteKegiatan');

            $this->assertDatabaseHas('gtk_kegiatan', [
                'gtk_kegiatan_id' => $activity->gtk_kegiatan_id,
                'deleted_at' => null,
            ]);
        }

        Livewire::test(Delete::class)
            ->call('confirmDelete', $freeActivity->gtk_kegiatan_id)
            ->call('deleteKegiatan');

        $this->assertSoftDeleted('gtk_kegiatan', [
            'gtk_kegiatan_id' => $freeActivity->gtk_kegiatan_id,
        ]);
    }

    private function createTahunAjar(string $nama, int $urutan): TahunAjar
    {
        return TahunAjar::create([
            'nama_tahun_ajar' => $nama,
            'urutan' => $urutan,
            'status' => 'Aktif',
        ]);
    }

    private function createKegiatan(TahunAjar $tahunAjar, string $nama): Kegiatan
    {
        return Kegiatan::create([
            'ms_tahun_ajar_id' => $tahunAjar->ms_tahun_ajar_id,
            'nama_kegiatan' => $nama,
            'status' => 'DRAFT',
        ]);
    }
}
