<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\KondisiBarang;
use App\Http\Requests\StoreBarangRequest;
use App\Http\Requests\UpdateBarangRequest;
use App\Models\Barang;
use App\Services\BarangService;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BarangController extends Controller
{
    private const SARAN_NAMA = ['Kursi Roda', 'AC', 'Kasur Pasien', 'Meja Kerja', 'Lemari', 'TV', 'Dispenser'];

    private const SARAN_LOKASI = ['Ruang IGD', 'Poli Anak', 'Rawat Inap Melati', 'Gudang RT', 'Lobby Utama'];

    private const MAKS_LABEL = 60;

    public function __construct(private readonly BarangService $service) {}

    public function index(Request $request): View
    {
        $filter = $this->filter($request);

        $perKondisi = Barang::query()
            ->selectRaw('kondisi, sum(jumlah) as total')
            ->groupBy('kondisi')
            ->toBase()
            ->pluck('total', 'kondisi')
            ->map(fn ($total): int => (int) $total);

        return view('barang.index', [
            'barangs' => Barang::query()->saring($filter)->latest()->latest('id')->paginate(12)->withQueryString(),
            'filter' => $filter,
            'daftarLokasi' => Barang::query()->distinct()->orderBy('lokasi')->pluck('lokasi'),
            'perKondisi' => $perKondisi,
            'totalUnit' => (int) $perKondisi->sum(),
            'totalCatatan' => Barang::count(),
            'hariIni' => Barang::whereDate('created_at', today())->count(),
        ]);
    }

    public function create(Request $request): View
    {
        return $this->form(new Barang([
            'lokasi' => $request->string('lokasi')->limit(120, '')->value(),
            'jumlah' => 1,
            'satuan' => 'Unit',
            'kondisi' => KondisiBarang::Baik,
        ]));
    }

    public function store(StoreBarangRequest $request): RedirectResponse
    {
        $barang = $this->service->simpan(
            Arr::except($request->validated(), 'foto'),
            $request->file('foto'),
            $request->user(),
        );

        $pesan = ['pesan' => "{$barang->nama} tersimpan dengan kode {$barang->kode}."];

        return $request->boolean('lanjut')
            ? to_route('barang.create', ['lokasi' => $barang->lokasi])->with([...$pesan, 'tersimpan' => $barang->kode])
            : to_route('barang.show', $barang)->with($pesan);
    }

    public function show(Barang $barang): View
    {
        return view('barang.show', [
            'barang' => $barang->load(['user', 'riwayat.user']),
            'qr' => $this->qr($barang),
        ]);
    }

    public function edit(Barang $barang): View
    {
        return $this->form($barang);
    }

    public function update(UpdateBarangRequest $request, Barang $barang): RedirectResponse
    {
        $this->service->perbarui($barang, Arr::except($request->validated(), 'foto'), $request->file('foto'), $request->user());

        return to_route('barang.show', $barang)->with('pesan', 'Perubahan tersimpan.');
    }

    public function kondisi(Request $request, Barang $barang): RedirectResponse
    {
        $data = $request->validate(
            ['kondisi' => ['required', 'in:'.implode(',', array_column(KondisiBarang::cases(), 'value'))], 'keterangan' => ['nullable', 'string', 'max:500']],
            ['kondisi.*' => 'Pilih salah satu kondisi.', 'keterangan.*' => 'Keterangan maksimal 500 huruf.'],
        );

        $lama = $barang->kondisi;
        $this->service->perbarui($barang, ['kondisi' => $data['kondisi']], null, $request->user(), $data['keterangan'] ?? null);

        return to_route('barang.show', $barang)->with(
            'pesan',
            $barang->kondisi === $lama ? 'Kondisinya masih sama, tidak ada yang diubah.' : "Kondisi diubah menjadi {$barang->kondisi->label()}.",
        );
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        $barang->delete();

        return to_route('dashboard')->with(['pesan' => "{$barang->nama} ({$barang->kode}) dihapus.", 'dihapus' => $barang->kode]);
    }

    public function restore(Barang $barang): RedirectResponse
    {
        $barang->restore();

        return to_route('barang.show', $barang)->with('pesan', 'Barang dikembalikan.');
    }

    /** Served through PHP so photos show up even without `php artisan storage:link`, and only to signed-in staff. */
    public function foto(Barang $barang): StreamedResponse
    {
        abort_unless(Storage::disk('public')->exists($barang->foto), 404);

        return Storage::disk('public')->response($barang->foto, null, ['Cache-Control' => 'private, max-age=31536000']);
    }

    public function label(Request $request): View
    {
        $query = Barang::query()->saring($this->filter($request));

        if ($request->filled('kode')) {
            $query->where('kode', $request->string('kode')->value());
        }

        $total = (clone $query)->count();

        return view('barang.label', [
            'label' => $query->orderBy('lokasi')->orderBy('kode')->limit(self::MAKS_LABEL)->get()
                ->map(fn (Barang $barang): array => ['barang' => $barang, 'qr' => $this->qr($barang)]),
            'total' => $total,
            'lokal' => in_array($request->getHost(), ['localhost', '127.0.0.1', '[::1]'], true),
        ]);
    }

    public function csv(Request $request): StreamedResponse
    {
        $query = Barang::query()->saring($this->filter($request))->with('user')->latest()->latest('id');

        return response()->streamDownload(function () use ($query): void {
            $berkas = fopen('php://output', 'w') ?: throw new RuntimeException('Rekap gagal dibuat.');
            // BOM and ";" so Excel with Indonesian regional settings opens it in proper columns.
            fwrite($berkas, "\xEF\xBB\xBF");
            $tulis = fn (array $baris) => fputcsv($berkas, array_map($this->amanDiExcel(...), $baris), ';', '"', '');

            $tulis(['Kode', 'Nama Barang', 'Lokasi', 'Jumlah', 'Satuan', 'Kondisi', 'Catatan', 'Dicatat Oleh', 'Waktu Catat', 'Tautan Detail']);

            foreach ($query->lazy(500) as $barang) {
                $tulis([
                    $barang->kode, $barang->nama, $barang->lokasi, $barang->jumlah, $barang->satuan,
                    $barang->kondisi->label(), $barang->catatan, $barang->user?->name,
                    $barang->created_at->format('d/m/Y H:i'), route('barang.show', $barang),
                ]);
            }

            fclose($berkas);
        }, 'rekap-barang-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** A cell starting with = + - @ would run as a formula when the file is opened. */
    private function amanDiExcel(mixed $nilai): string
    {
        $teks = (string) $nilai;

        return preg_match('/^[=+\-@\t\r]/', $teks) === 1 ? "'".$teks : $teks;
    }

    /** @return array{q: string, lokasi: string, kondisi: string} */
    private function filter(Request $request): array
    {
        // Non-string input (?q[]=x) is treated as empty.
        $ambil = fn (string $kunci): string => is_string($nilai = $request->query($kunci)) ? $nilai : '';

        return ['q' => $ambil('q'), 'lokasi' => $ambil('lokasi'), 'kondisi' => $ambil('kondisi')];
    }

    private function form(Barang $barang): View
    {
        $terpakai = Barang::query()->select('lokasi')->groupBy('lokasi')->orderByRaw('max(created_at) desc')->pluck('lokasi');

        return view('barang.form', [
            'barang' => $barang,
            'saranNama' => self::SARAN_NAMA,
            'daftarLokasi' => $terpakai->merge(self::SARAN_LOKASI)->unique()->values(),
        ]);
    }

    private function qr(Barang $barang): string
    {
        $svg = (new Writer(new ImageRenderer(new RendererStyle(240, 0), new SvgImageBackEnd)))
            ->writeString(route('barang.show', $barang));

        // Drop the XML declaration so the SVG can sit inline in HTML.
        return substr($svg, (int) strpos($svg, '<svg'));
    }
}
