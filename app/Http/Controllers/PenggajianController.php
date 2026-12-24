<?php

namespace App\Http\Controllers;

use App\Models\Penggajian;
use App\Models\Tukang;
use App\Models\PeriodeGaji;
use App\Models\Kehadiran;
use App\Models\Lembur;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class PenggajianController extends Controller
{
    // buat admin
    public function index()
    {
        $penggajians = Penggajian::with(['tukang', 'periode'])
            ->latest()
            ->paginate(10);

        $tukangs = Tukang::orderBy('nama_tukang')->get();

        $periodes = PeriodeGaji::orderBy('tanggal_mulai', 'desc')->get();

        return view('pages.penggajian.index', compact(
            'penggajians',
            'tukangs',
            'periodes'
        ));
    }

    public function gajiSaya()
    {
        // Pastikan hanya akun Tukang yang bisa mengakses
        abort_unless(
            auth('tukang')->check(),
            403,
            'Anda tidak memiliki akses.'
        );

        // Ambil id tukang yang sedang login
        $tukangId = auth('tukang')->id();

        // Ambil hanya data penggajian milik tgukang tersebut
        $penggajians = Penggajian::with('periode')
            ->where('tukang_id', $tukangId)
            ->latest()
            ->paginate(10);

        $tukang = Tukang::findOrFail($tukangId);

        return view('pages.penggajian.gaji-saya', compact(
            'penggajians',
            'tukang'
        ));
    }

    public function create()
    {
        $tukangs = Tukang::orderBy('nama_tukang')->get();

        $periodes = PeriodeGaji::where('status', 'Aktif')
            ->orderByDesc('tanggal_mulai')
            ->get();

        return view('pages.penggajian.add', compact('tukangs', 'periodes'));
    }

    public function getDataOtomatis(Request $request)
    {
        $request->validate([
            'tukang_id' => 'required|exists:tukangs,id',
            'periode_id' => 'required|exists:periode_gajis,id',
        ]);

        $tukang = Tukang::findOrFail($request->tukang_id);
        $periode = PeriodeGaji::findOrFail($request->periode_id);

        // Ambil seluruh kehadiran tukang sesuai periode
        $totalKehadiran = Kehadiran::where('tukang_id', $tukang->id)
            ->whereDate('tanggal', '>=', $periode->tanggal_mulai)
            ->whereDate('tanggal', '<=', $periode->tanggal_selesai)
            ->count();

        // Ambil total jam lembur sesuai periode
        $totalLembur = Lembur::where('tukang_id', $tukang->id)
            ->whereDate('tanggal', '>=', $periode->tanggal_mulai)
            ->whereDate('tanggal', '<=', $periode->tanggal_selesai)
            ->sum('total_jam');

        $upahHarian = (float) $tukang->upah_harian;

        $totalUpah = $totalKehadiran * $upahHarian;

        return response()->json([
            'success' => true,
            'nama_tukang' => $tukang->nama_tukang,
            'total_kehadiran' => $totalKehadiran,
            'upah_harian' => $upahHarian,
            'total_upah' => $totalUpah,
            'total_lembur' => (float) $totalLembur,
        ]);
    }

    private function hitungDataPenggajian($tukangId, $periodeId)
    {
        $tukang = Tukang::findOrFail($tukangId);
        $periode = PeriodeGaji::findOrFail($periodeId);

        $totalKehadiran = Kehadiran::where('tukang_id', $tukang->id)
            ->whereDate('tanggal', '>=', $periode->tanggal_mulai)
            ->whereDate('tanggal', '<=', $periode->tanggal_selesai)
            ->count();

        $totalLembur = Lembur::where('tukang_id', $tukang->id)
            ->whereDate('tanggal', '>=', $periode->tanggal_mulai)
            ->whereDate('tanggal', '<=', $periode->tanggal_selesai)
            ->sum('total_jam');

        $upahHarian = (float) $tukang->upah_harian;

        $totalUpah = $totalKehadiran * $upahHarian;

        return [
            'total_kehadiran' => $totalKehadiran,
            'upah_harian' => $upahHarian,
            'total_upah' => $totalUpah,
            'total_lembur' => (float) $totalLembur,
        ];
    }

    public function store(Request $request)
    {
        $request->validate([
            'tukang_id' => [
                'required',
                'exists:tukangs,id',
                Rule::unique('penggajians')->where(function ($query) use ($request) {
                    return $query->where('periode_id', $request->periode_id);
                }),
            ],
            'periode_id' => 'required|exists:periode_gajis,id',
            'upah_lembur' => 'required|numeric|min:0',
        ], [
            'tukang_id.unique' => 'Tukang tersebut sudah memiliki penggajian pada periode ini.',
        ]);

        $data = $this->hitungDataPenggajian(
            $request->tukang_id,
            $request->periode_id
        );

        $upahLembur = (float) $request->upah_lembur;

        $totalGaji = $data['total_upah']
            + ($data['total_lembur'] * $upahLembur);

        Penggajian::create([
            'tukang_id' => $request->tukang_id,
            'periode_id' => $request->periode_id,
            'admin_id' => auth()->id(),

            'total_kehadiran' => $data['total_kehadiran'],
            'upah_harian' => $data['upah_harian'],
            'total_upah' => $data['total_upah'],

            'total_lembur' => $data['total_lembur'],
            'upah_lembur' => $upahLembur,

            'total_gaji' => $totalGaji,
        ]);

        return redirect()
            ->route('penggajians.index')
            ->with('success', 'Data penggajian berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $penggajian = Penggajian::findOrFail($id);

        $tukangs = Tukang::orderBy('nama_tukang')->get();
        $periodes = PeriodeGaji::orderByDesc('id')->get();

        return view('pages.penggajian.edit', compact(
            'penggajian',
            'tukangs',
            'periodes'
        ));
    }

    public function update(Request $request, $id)
    {
        $penggajian = Penggajian::findOrFail($id);

        $request->validate([
            'tukang_id' => [
                'required',
                'exists:tukangs,id',
                Rule::unique('penggajians')
                    ->where(function ($query) use ($request) {
                        return $query->where('periode_id', $request->periode_id);
                    })
                    ->ignore($penggajian->id),
            ],
            'periode_id' => 'required|exists:periode_gajis,id',
            'upah_lembur' => 'required|numeric|min:0',
        ], [
            'tukang_id.unique' => 'Tukang tersebut sudah memiliki penggajian pada periode ini.',
        ]);

        $data = $this->hitungDataPenggajian(
            $request->tukang_id,
            $request->periode_id
        );

        $upahLembur = (float) $request->upah_lembur;

        $totalGaji = $data['total_upah']
            + ($data['total_lembur'] * $upahLembur);

        $penggajian->update([
            'tukang_id' => $request->tukang_id,
            'periode_id' => $request->periode_id,

            'total_kehadiran' => $data['total_kehadiran'],
            'upah_harian' => $data['upah_harian'],
            'total_upah' => $data['total_upah'],

            'total_lembur' => $data['total_lembur'],
            'upah_lembur' => $upahLembur,

            'total_gaji' => $totalGaji,
        ]);

        return redirect()
            ->route('penggajians.index')
            ->with('success', 'Data penggajian berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $penggajian = Penggajian::findOrFail($id);
        $penggajian->delete();

        return redirect()
            ->route('penggajians.index')
            ->with('success', 'Data penggajian berhasil dihapus.');
    }

    public function exportPdf(Request $request)
    {
        $request->validate([
            'tukang_id' => 'required|exists:tukangs,id',
            'periode_id' => 'required|exists:periode_gajis,id',
        ]);

        $tukang = Tukang::findOrFail($request->tukang_id);
        $periode = PeriodeGaji::findOrFail($request->periode_id);

        $penggajians = Penggajian::with(['tukang', 'periode'])
            ->where('tukang_id', $request->tukang_id)
            ->where('periode_id', $request->periode_id)
            ->get();

        if ($penggajians->isEmpty()) {
            return redirect()->back()->with(
                'error',
                'Data penggajian untuk tukang dan periode tersebut tidak ditemukan.'
            );
        }

        $pdf = Pdf::loadView('pages.penggajian.pdf', compact(
            'penggajians',
            'tukang',
            'periode'
        ))
            ->setPaper('A4', 'portrait');

        return $pdf->download(
            'Penggajian-' . str_replace(' ', '-', $tukang->nama_tukang) . '.pdf'
        );
    }
}
