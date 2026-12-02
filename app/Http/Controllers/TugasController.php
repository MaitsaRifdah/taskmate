<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTugasRequest;
use App\Models\MataKuliah;
use App\Models\Tugas;
use App\Services\Modul4\PengelolaTugasService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class TugasController extends Controller
{
    // Encapsulation: properti internal dikunci dengan private
    private string $urutanDefault;
    private ?PengelolaTugasService $pengelolaTugas = null;

    // Constructor: inisialisasi nilai awal saat controller dibuat
    public function __construct()
    {
        $this->urutanDefault = 'tenggat_terdekat';
    }

    // Encapsulation: helper private untuk membuat/mengambil instance Service OOP
    private function layanan(): PengelolaTugasService
    {
        if ($this->pengelolaTugas === null) {
            $this->pengelolaTugas = new PengelolaTugasService((int) Auth::id());
        }

        return $this->pengelolaTugas;
    }

    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));
        $status = trim((string) $request->query('status', '')); // Filter status Modul 4
        $prioritas = trim((string) $request->query('prioritas', ''));
        $mataKuliahId = $request->integer('mata_kuliah_id');
        $urut = (string) $request->query('urut', $this->urutanDefault);

        $query = Tugas::milik((int) Auth::id())
            ->with('mataKuliah')
            ->filterStatus($status)
            ->when($cari !== '', fn ($builder) =>
                $builder->whereRaw('lower(judul) like ?', ['%'.mb_strtolower($cari).'%'])
            )
            ->when(in_array($prioritas, ['rendah', 'sedang', 'tinggi'], true),
                fn ($builder) => $builder->where('prioritas', $prioritas)
            )
            ->when($mataKuliahId > 0,
                fn ($builder) => $builder->where('mata_kuliah_id', $mataKuliahId)
            );

        $query = match ($urut) {
            'tenggat_terjauh' => $query->orderByDesc('tenggat'),
            'prioritas_tinggi' => $query->orderByRaw(
                "CASE prioritas WHEN 'tinggi' THEN 1 WHEN 'sedang' THEN 2 ELSE 3 END"
            ),
            // Diurutkan lewat subquery (bukan join) supaya kolom user_id tidak ambigu.
            'mata_kuliah' => $query
                ->orderBy(
                    MataKuliah::select('nama')
                        ->whereColumn('mata_kuliahs.id', 'tugas.mata_kuliah_id')
                )
                ->orderBy('tenggat'),
            'judul' => $query->orderBy('judul'),
            default => $query->orderBy('tenggat'),
        };

        $daftarTugas = $query->get();

        $daftarMataKuliah = MataKuliah::milik((int) Auth::id())
            ->orderBy('nama')
            ->get();

        return view('tugas.index', compact(
            'daftarTugas',
            'cari',
            'status',
            'prioritas',
            'mataKuliahId',
            'urut',
            'daftarMataKuliah'
        ))->with('galat', false);
    }

    public function create(): View
    {
        $namaMataKuliah = MataKuliah::milik((int) Auth::id())
            ->orderBy('nama')
            ->pluck('nama');

        return view('tugas.create', compact('namaMataKuliah'));
    }

    public function store(StoreTugasRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $userId = (int) Auth::id();

        DB::transaction(function () use ($data, $userId) {
            $namaMataKuliah = preg_replace(
                '/\s+/',
                ' ',
                trim($data['mata_kuliah'])
            );

            $mataKuliah = MataKuliah::milik($userId)
                ->whereRaw('lower(nama) = ?', [
                    mb_strtolower($namaMataKuliah)
                ])
                ->first();

            if (! $mataKuliah) {
                $mataKuliah = MataKuliah::create([
                    'user_id' => $userId,
                    'nama' => $namaMataKuliah
                ]);
            }

            Tugas::create([
                'user_id' => $userId,
                'mata_kuliah_id' => $mataKuliah->id,
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'tenggat' => $data['tenggat'],
                'prioritas' => $data['prioritas'],
                'status' => 'belum_dikerjakan',
            ]);
        });

        return redirect()
            ->route('tugas.index')
            ->with('sukses', 'Tugas berhasil ditambahkan.');
    }

    // Detail tugas (Modul 4 - FR-13)
    public function show(Tugas $tuga): View
    {
        Gate::authorize('view', $tuga);

        $tuga->load('mataKuliah');

        return view('tugas.show', ['tugas' => $tuga]);
    }

    // Form ubah tugas (Modul 4 - FR-14)
    public function edit(Tugas $tuga): View
    {
        Gate::authorize('update', $tuga);

        $tuga->load('mataKuliah');

        $namaMataKuliah = MataKuliah::milik((int) Auth::id())
            ->orderBy('nama')
            ->pluck('nama');

        return view('tugas.edit', [
            'tugas' => $tuga,
            'namaMataKuliah' => $namaMataKuliah
        ]);
    }

    // Simpan perubahan tugas menggunakan Service OOP (Modul 4 - FR-14)
    public function update(
        StoreTugasRequest $request,
        Tugas $tuga
    ): RedirectResponse {
        Gate::authorize('update', $tuga);

        try {
            $this->layanan()->perbaruiTugas($tuga, $request->validated());
        } catch (\DomainException $e) {
            return back()->withInput()->with('galat_pesan', $e->getMessage());
        }

        return redirect()
            ->route('tugas.show', $tuga)
            ->with('sukses', 'Tugas berhasil diperbarui.');
    }

    // Ubah status tugas secara polimorfik (Modul 4 - FR-16)
    public function ubahStatus(Request $request, Tugas $tuga): RedirectResponse
    {
        Gate::authorize('update', $tuga);

        $validated = $request->validate([
            'status' => ['required', 'in:belum_dikerjakan,sedang_dikerjakan,selesai'],
        ]);

        try {
            $this->layanan()->prosesPerubahanStatus($tuga, $validated['status']);
        } catch (\DomainException $e) {
            return back()->with('galat_pesan', $e->getMessage());
        }

        return back()->with('sukses', 'Status tugas berhasil diperbarui.');
    }

    // Hapus tugas menggunakan Service OOP (Modul 4 - FR-15)
    public function destroy(Tugas $tuga): RedirectResponse
    {
        Gate::authorize('delete', $tuga);

        $this->layanan()->hapusTugas($tuga);

        return redirect()
            ->route('tugas.index')
            ->with('sukses', 'Tugas berhasil dihapus.');
    }
}