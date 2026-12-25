<?php

namespace App\Http\Controllers;

use App\Models\Penggajian;
use App\Models\Tukang;
use App\Models\PeriodeGaji;
use App\Models\Kehadiran;
use App\Models\Lembur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class PenggajianController extends Controller
{
    private const TARIF_LEMBUR = 25000;

    private function cekAdmin(): void
    {
        abort_unless(
            Auth::guard('web')->user()?->role === 'admin',
            403,
            'Anda tidak memiliki akses.'
        );
    }

    /**
     * Data tukang (akun role tukang), diurutkan berdasarkan nama.
     */
    private function daftarTukang()
    {
        return Tukang::with('user')
            ->whereHas('user', fn($query) => $query->where('role', 'tukang'))
            ->get()
            ->sortBy('user.name')
            ->values();
    }

    public function index()
    {
        $this->cekAdmin();

        $penggajians = Penggajian::with(['user', 'periode'])
            ->latest()
            ->paginate(10);

        $tukangs = $this->daftarTukang();
        $periodes = PeriodeGaji::orderByDesc('tanggal_mulai')->get();

        return view('pages.penggajian.index', compact('penggajians', 'tukangs', 'periodes'));
    }

    public function gajiSaya()
    {
        $user = Auth::guard('web')->user();

        abort_unless($user?->role === 'tukang', 403, 'Anda tidak memiliki akses.');

        $penggajians = Penggajian::with('periode')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        // Lembur dihitung ulang dari data terbaru (hanya untuk tampilan).
        foreach ($penggajians as $item) {
            $jam = (float) Lembur::where('user_id', $user->id)
                ->whereDate('tanggal', '>=', $item->periode->tanggal_mulai)
                ->whereDate('tanggal', '<=', $item->periode->tanggal_selesai)
                ->sum('total_jam');

            $item->total_lembur = $jam;
            $item->upah_lembur = self::TARIF_LEMBUR;
            $item->total_gaji = (float) $item->total_upah + ($jam * self::TARIF_LEMBUR);
        }

        $lemburs = Lembur::where('user_id', $user->id)
            ->orderByDesc('tanggal')
            ->get();

        $tarif = self::TARIF_LEMBUR;

        return view('pages.penggajian.gaji-saya', compact('penggajians', 'user', 'lemburs', 'tarif'));
    }

    public function create()
    {
        $this->cekAdmin();

        $tukangs = $this->daftarTukang();

        $periodes = PeriodeGaji::where('status', 'Aktif')
            ->orderByDesc('tanggal_mulai')
            ->get();

        return view('pages.penggajian.add', compact('tukangs', 'periodes'));
    }

    public function getDataOtomatis(Request $request)
    {
        $this->cekAdmin();

        $request->validate([
            'user_id' => 'required|exists:tukangs,user_id',
            'periode_id' => 'required|exists:periode_gajis,id',
        ]);

        return response()->json(
            $this->hitungDataPenggajian($request->user_id, $request->periode_id)
        );
    }

    private function hitungDataPenggajian($userId, $periodeId): array
    {
        $tukang = Tukang::where('user_id', $userId)->firstOrFail();
        $periode = PeriodeGaji::findOrFail($periodeId);

        // Hanya Hadir dan Terlambat yang dibayar
        $totalKehadiran = Kehadiran::where('user_id', $userId)
            ->whereIn('status_kehadiran', ['Hadir', 'Terlambat'])
            ->whereDate('tanggal', '>=', $periode->tanggal_mulai)
            ->whereDate('tanggal', '<=', $periode->tanggal_selesai)
            ->count();

        $totalLembur = (float) Lembur::where('user_id', $userId)
            ->whereDate('tanggal', '>=', $periode->tanggal_mulai)
            ->whereDate('tanggal', '<=', $periode->tanggal_selesai)
            ->sum('total_jam');

        $upahHarian = (float) $tukang->upah_harian;
        $totalUpah = $totalKehadiran * $upahHarian;

        return [
            'total_kehadiran' => $totalKehadiran,
            'upah_harian' => $upahHarian,
            'total_upah' => $totalUpah,
            'total_lembur' => $totalLembur,
            'upah_lembur' => self::TARIF_LEMBUR,
            'total_gaji' => $totalUpah + ($totalLembur * self::TARIF_LEMBUR),
        ];
    }

    private function validasi(Request $request, ?Penggajian $penggajian = null): void
    {
        $request->validate([
            'user_id' => [
                'required',
                'exists:tukangs,user_id',
                Rule::unique('penggajians')
                    ->where(fn($query) => $query->where('periode_id', $request->periode_id))
                    ->ignore($penggajian?->id),
            ],
            'periode_id' => 'required|exists:periode_gajis,id',
        ], [
            'user_id.unique' => 'Tukang tersebut sudah memiliki penggajian pada periode ini.',
        ]);
    }

    public function store(Request $request)
    {
        $this->cekAdmin();
        $this->validasi($request);

        $data = $this->hitungDataPenggajian($request->user_id, $request->periode_id);

        Penggajian::create($data + [
            'user_id' => $request->user_id,
            'periode_id' => $request->periode_id,
            'admin_id' => Auth::guard('web')->id(),
        ]);

        return redirect()
            ->route('penggajians.index')
            ->with('success', 'Data penggajian berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $this->cekAdmin();

        $penggajian = Penggajian::findOrFail($id);
        $tukangs = $this->daftarTukang();
        $periodes = PeriodeGaji::orderByDesc('tanggal_mulai')->get();

        return view('pages.penggajian.edit', compact('penggajian', 'tukangs', 'periodes'));
    }

    public function update(Request $request, $id)
    {
        $this->cekAdmin();

        $penggajian = Penggajian::findOrFail($id);
        $this->validasi($request, $penggajian);

        $data = $this->hitungDataPenggajian($request->user_id, $request->periode_id);

        $penggajian->update($data + [
            'user_id' => $request->user_id,
            'periode_id' => $request->periode_id,
        ]);

        return redirect()
            ->route('penggajians.index')
            ->with('success', 'Data penggajian berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->cekAdmin();

        Penggajian::findOrFail($id)->delete();

        return redirect()
            ->route('penggajians.index')
            ->with('success', 'Data penggajian berhasil dihapus.');
    }

    public function exportPdf(Request $request)
    {
        $this->cekAdmin();

        $request->validate([
            'user_id' => 'required|exists:tukangs,user_id',
            'periode_id' => 'required|exists:periode_gajis,id',
        ]);

        $user = User::where('role', 'tukang')->findOrFail($request->user_id);
        $periode = PeriodeGaji::findOrFail($request->periode_id);

        $penggajians = Penggajian::with(['user', 'periode'])
            ->where('user_id', $user->id)
            ->where('periode_id', $periode->id)
            ->get();

        if ($penggajians->isEmpty()) {
            return redirect()->back()->with(
                'error',
                'Data penggajian untuk tukang dan periode tersebut tidak ditemukan.'
            );
        }

        $pdf = Pdf::loadView('pages.penggajian.pdf', compact('penggajians', 'user', 'periode'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('Penggajian-' . str_replace(' ', '-', $user->name) . '.pdf');
    }
}
