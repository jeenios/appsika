<?php

namespace App\Http\Controllers;

use App\Models\Lembur;
use App\Models\Tukang;
use App\Models\Proyek;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LemburController extends Controller
{
    /**
     * Memeriksa apakah pengguna adalah admin.
     */
    private function isAdmin()
    {
        return auth()->user()->role === 'admin';
    }

    /**
     * Mengambil data tukang, proyek, dan mandor.
     */
    private function getData()
    {
        $proyeks = Proyek::query();

        if (!$this->isAdmin()) {
            $proyeks->where('mandor_id', auth()->id());
        }

        $tukangs = Tukang::with('proyek')
            ->when(!$this->isAdmin(), function ($query) {
                $query->whereHas('proyek', function ($q) {
                    $q->where('mandor_id', auth()->id());
                });
            })
            ->orderBy('nama_tukang')
            ->get();

        return [
            'tukangs' => $tukangs,
            'proyeks' => $proyeks->get(),
            'mandors' => User::where('role', 'mandor')->get(),
        ];
    }

    /**
     * Menghitung total jam lembur.
     */
    private function hitungTotalJam($jamMulai, $jamSelesai)
    {
        $mulai = Carbon::createFromFormat('H:i', $jamMulai);
        $selesai = Carbon::createFromFormat('H:i', $jamSelesai);

        // Jika melewati tengah malam.
        if ($selesai->lessThanOrEqualTo($mulai)) {
            $selesai->addDay();
        }

        return round($mulai->diffInMinutes($selesai) / 60, 2);
    }

    /**
     * Mengambil data proyek dan mandor berdasarkan tukang.
     */
    private function getPenempatanTukang($tukangId)
    {
        $tukang = Tukang::with('proyek')->findOrFail($tukangId);

        $proyek = $tukang->proyek;

        if (!$proyek) {
            return null;
        }

        if (!$proyek->mandor_id) {
            return null;
        }

        return [
            'tukang' => $tukang,
            'proyek' => $proyek,
            'mandor_id' => $proyek->mandor_id,
            'proyek_id' => $proyek->id,
        ];
    }

    /**
     * Menampilkan daftar lembur.
     */
    public function index()
    {
        $lemburs = Lembur::with([
            'tukang',
            'mandor',
            'proyek',
        ])
            ->when(!$this->isAdmin(), function ($query) {
                $query->where('mandor_id', auth()->id());
            })
            ->latest()
            ->paginate(10);

        return view('pages.lembur.index', compact('lemburs'));
    }

    /**
     * Menampilkan form tambah lembur.
     */
    public function create()
    {
        $data = $this->getData();

        return view('pages.lembur.add', $data);
    }

    /**
     * Menyimpan data lembur.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tukang_id' => 'required|exists:tukangs,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|different:jam_mulai',
        ], [
            'tukang_id.required' => 'Nama tukang wajib dipilih.',
            'tukang_id.exists' => 'Tukang tidak ditemukan.',
            'tanggal.required' => 'Tanggal lembur wajib diisi.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.different' => 'Jam selesai tidak boleh sama dengan jam mulai.',
        ]);

        $penempatan = $this->getPenempatanTukang($validated['tukang_id']);

        if (!$penempatan) {
            return back()
                ->withInput()
                ->withErrors([
                    'tukang_id' => 'Tukang belum memiliki proyek atau proyek belum memiliki mandor.',
                ]);
        }

        // Mandor hanya boleh memilih tukang dari proyeknya sendiri.
        if (
            !$this->isAdmin() &&
            $penempatan['mandor_id'] != auth()->id()
        ) {
            abort(403, 'Anda tidak memiliki akses ke tukang ini.');
        }

        Lembur::create([
            'tukang_id' => $penempatan['tukang']->id,
            'mandor_id' => $penempatan['mandor_id'],
            'proyek_id' => $penempatan['proyek_id'],
            'tanggal' => $validated['tanggal'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'total_jam' => $this->hitungTotalJam(
                $validated['jam_mulai'],
                $validated['jam_selesai']
            ),
        ]);

        return redirect()
            ->route('lemburs.index')
            ->with('success', 'Data lembur berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit lembur.
     */
    public function edit($id)
    {
        $lembur = Lembur::with([
            'tukang',
            'mandor',
            'proyek',
        ])
            ->when(!$this->isAdmin(), function ($query) {
                $query->where('mandor_id', auth()->id());
            })
            ->findOrFail($id);

        $data = $this->getData();

        return view(
            'pages.lembur.edit',
            array_merge($data, compact('lembur'))
        );
    }

    /**
     * Memperbarui data lembur.
     */
    public function update(Request $request, $id)
    {
        $lembur = Lembur::query()
            ->when(!$this->isAdmin(), function ($query) {
                $query->where('mandor_id', auth()->id());
            })
            ->findOrFail($id);

        $validated = $request->validate([
            'tukang_id' => 'required|exists:tukangs,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|different:jam_mulai',
        ], [
            'tukang_id.required' => 'Nama tukang wajib dipilih.',
            'tukang_id.exists' => 'Tukang tidak ditemukan.',
            'tanggal.required' => 'Tanggal lembur wajib diisi.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.different' => 'Jam selesai tidak boleh sama dengan jam mulai.',
        ]);

        $penempatan = $this->getPenempatanTukang($validated['tukang_id']);

        if (!$penempatan) {
            return back()
                ->withInput()
                ->withErrors([
                    'tukang_id' => 'Tukang belum memiliki proyek atau proyek belum memiliki mandor.',
                ]);
        }

        if (
            !$this->isAdmin() &&
            $penempatan['mandor_id'] != auth()->id()
        ) {
            abort(403, 'Anda tidak memiliki akses ke tukang ini.');
        }

        $lembur->update([
            'tukang_id' => $penempatan['tukang']->id,
            'mandor_id' => $penempatan['mandor_id'],
            'proyek_id' => $penempatan['proyek_id'],
            'tanggal' => $validated['tanggal'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'total_jam' => $this->hitungTotalJam(
                $validated['jam_mulai'],
                $validated['jam_selesai']
            ),
        ]);

        return redirect()
            ->route('lemburs.index')
            ->with('success', 'Data lembur berhasil diperbarui.');
    }

    /**
     * Menghapus data lembur.
     */
    public function destroy($id)
    {
        $lembur = Lembur::query()
            ->when(!$this->isAdmin(), function ($query) {
                $query->where('mandor_id', auth()->id());
            })
            ->findOrFail($id);

        $lembur->delete();

        return redirect()
            ->route('lemburs.index')
            ->with('success', 'Data lembur berhasil dihapus.');
    }
}
