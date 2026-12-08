<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BarangTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create());
    }

    /** @param  array<string, mixed>  $ubahan */
    private function catat(array $ubahan = []): Barang
    {
        $this->post(route('barang.store'), [
            'foto' => UploadedFile::fake()->image('foto.jpg', 800, 600),
            'nama' => 'Kursi Roda',
            'lokasi' => 'Ruang IGD',
            'jumlah' => 2,
            'satuan' => 'Unit',
            'kondisi' => 'baik',
            ...$ubahan,
        ])->assertSessionHasNoErrors()->assertRedirect();

        return Barang::latest('id')->firstOrFail();
    }

    public function test_halaman_utama_dan_formulir_tampil(): void
    {
        $this->get('/')->assertOk()->assertSee('Catat &amp; Foto Barang', false)->assertSee('Belum ada barang tercatat.');
        $this->get(route('barang.create'))->assertOk()->assertSee('capture="environment"', false);
    }

    public function test_simpan_barang_dengan_foto_dan_kode_berurutan(): void
    {
        $this->travelTo('2026-12-07 10:00:00');

        $pertama = $this->catat();
        $kedua = $this->catat();

        $this->assertSame('RT-202612-0001', $pertama->kode);
        $this->assertSame('RT-202612-0002', $kedua->kode);
        Storage::disk('public')->assertExists($pertama->foto);
        $this->assertCount(1, $pertama->riwayat);

        $this->get(route('barang.foto', $pertama))->assertOk();
        $this->get(route('barang.show', $pertama))->assertOk()->assertSee('Kursi Roda')->assertSee('<svg', false);
        $this->get(route('barang.label'))->assertOk()->assertSee('RT-202612-0002');
    }

    public function test_foto_wajib_dan_harus_gambar(): void
    {
        $data = ['nama' => 'AC', 'lokasi' => 'Lobby', 'jumlah' => 1, 'satuan' => 'Unit', 'kondisi' => 'baik'];

        $this->post(route('barang.store'), $data)->assertSessionHasErrors('foto');
        $this->post(route('barang.store'), [...$data, 'foto' => UploadedFile::fake()->create('virus.php', 5)])->assertSessionHasErrors('foto');
        $this->assertSame(0, Barang::count());
    }

    public function test_simpan_lalu_lanjut_membawa_ruangan(): void
    {
        $this->post(route('barang.store'), [
            'foto' => UploadedFile::fake()->image('a.jpg'), 'nama' => 'TV', 'lokasi' => 'Poli Anak',
            'jumlah' => 1, 'satuan' => 'Unit', 'kondisi' => 'baik', 'lanjut' => '1',
        ])->assertRedirect(route('barang.create', ['lokasi' => 'Poli Anak']));
    }

    public function test_ubah_kondisi_tercatat_di_riwayat(): void
    {
        $barang = $this->catat();

        $this->patch(route('barang.kondisi', $barang), ['kondisi' => 'rusak_ringan', 'keterangan' => 'Roda macet'])->assertRedirect();
        $this->patch(route('barang.kondisi', $barang), ['kondisi' => 'rusak_ringan'])->assertRedirect();

        $this->assertCount(2, $barang->riwayat()->get());
        $terbaru = $barang->riwayat()->firstOrFail();
        $this->assertSame('baik', $terbaru->kondisi_lama?->value);
        $this->assertSame('rusak_ringan', $terbaru->kondisi_baru->value);
        $this->get(route('barang.show', $barang))->assertSee('Baik menjadi Rusak Ringan')->assertSee('Roda macet');
    }

    public function test_ubah_data_dan_ganti_foto(): void
    {
        $barang = $this->catat();
        $fotoLama = $barang->foto;

        $this->get(route('barang.edit', $barang))->assertOk();
        $this->put(route('barang.update', $barang), [
            'foto' => UploadedFile::fake()->image('baru.png'), 'nama' => 'Kursi Roda Lipat', 'lokasi' => 'Gudang RT',
            'jumlah' => 1, 'satuan' => 'Unit', 'kondisi' => 'baik',
        ])->assertSessionHasNoErrors()->assertRedirect(route('barang.show', $barang));

        $this->assertSame('Kursi Roda Lipat', $barang->refresh()->nama);
        Storage::disk('public')->assertMissing($fotoLama);
        Storage::disk('public')->assertExists($barang->foto);
    }

    public function test_hapus_bisa_dibatalkan_dan_nomor_tidak_dipakai_ulang(): void
    {
        $barang = $this->catat();

        $this->delete(route('barang.destroy', $barang))->assertRedirect(route('dashboard'));
        $this->assertSoftDeleted($barang);
        $this->assertNotSame($barang->kode, $this->catat()->kode);

        $this->post(route('barang.restore', $barang))->assertRedirect(route('barang.show', $barang));
        $this->assertNotSoftDeleted($barang);
    }

    public function test_cari_dan_saring(): void
    {
        $this->catat(['nama' => 'Kursi Roda', 'lokasi' => 'Ruang IGD']);
        $this->catat(['nama' => 'Dispenser', 'lokasi' => 'Lobby Utama', 'kondisi' => 'rusak_berat']);

        $this->get('/?q=KURSI')->assertSee('1 barang cocok');
        $this->get('/?kondisi=perlu_perbaikan')->assertSee('1 barang cocok');
        $this->get('/?lokasi=Lobby+Utama')->assertSee('1 barang cocok');
        $this->get('/?q=%25')->assertSee('Tidak ada barang yang cocok.');
        $this->get('/?q[]=x')->assertOk();
    }

    public function test_ekspor_csv_mengikuti_saringan_dan_aman_dari_formula(): void
    {
        $this->catat(['nama' => '=HYPERLINK("x")', 'lokasi' => 'Ruang IGD']);
        $this->catat(['nama' => 'Dispenser', 'lokasi' => 'Lobby Utama']);

        $balasan = $this->get(route('barang.csv', ['lokasi' => 'Ruang IGD']))->assertOk()->assertDownload();
        $isi = $balasan->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBFKode;", $isi);
        $this->assertStringContainsString("'=HYPERLINK", $isi);
        $this->assertStringNotContainsString('Dispenser', $isi);
    }

    public function test_seeder_membuat_akun_demo_dan_foto_lokal(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'rt@rsud.local']);
        $this->assertSame(14, Barang::count());
        Barang::all()->each(fn (Barang $barang) => Storage::disk('public')->assertExists($barang->foto));
    }
}
