<?php

namespace App\Http\Controllers;

use App\Models\Lembur;
use App\Models\Tukang;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LemburController extends Controller
{
    private function user()
    {
        return Auth::guard('web')->user();
    }

    private function cekAkses(): void
    {
        abort_unless($this->user()?->role === 'mandor', 403, 'Anda tidak memiliki akses.');
    }

    /**
     * Lembur milik mandor yang login.
     */
    private function lemburMandor()
    {
        return Lembur::where('mandor_id', $this->user()->id);
    }

    /**
     * Daftar tukang aktif pada proyek mandor.
     */
    private function getData(): array
    {
        $tukangs = Tukang::with(['user', 'proyek'])
            ->where('status', 'aktif')
            ->whereHas('user', fn($q) => $q->where('role', 'tukang'))
            ->whereHas('proyek', fn($q) => $q->where('mandor_id', $this->user()->id))
            ->get();

        return compact('tukangs');
    }

    private function hitungTotalJam(string $jamMulai, string $jamSelesai): float
    {
        $mulai = Carbon::createFromFormat('H:i', $jamMulai);
        $selesai = Carbon::createFromFormat('H:i', $jamSelesai);

        if ($selesai->lessThanOrEqualTo($mulai)) {
            $selesai->addDay();
        }

        return round($mulai->diffInMinutes($selesai) / 60, 2);
    }

    private function getPenempatanTukang(int $userId): Tukang
    {
        $user = User::where('role', 'tukang')->findOrFail($userId);

        $penempatan = Tukang::with('proyek')
            ->where('user_id', $user->id)
            ->where('status', 'aktif')
            ->first();

        abort_if(!$penempatan, 422, 'Tukang belum memiliki penempatan proyek aktif.');
        abort_if(!$penempatan->proyek, 422, 'Proyek penempatan tukang tidak ditemukan.');
        abort_unless(
            (int) $penempatan->proyek->mandor_id === (int) $this->user()->id,
            403,
            'Anda tidak memiliki akses ke tukang ini.'
        );

        return $penempatan;
    }

    /**
     * Validasi input dan susun data untuk disimpan.
     */
    private function dataValid(Request $request): array
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|different:jam_mulai',
        ], [
            'user_id.required' => 'Nama tukang wajib dipilih.',
            'user_id.exists' => 'Akun tukang tidak ditemukan.',
            'tanggal.required' => 'Tanggal lembur wajib diisi.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.different' => 'Jam selesai tidak boleh sama dengan jam mulai.',
        ]);

        $penempatan = $this->getPenempatanTukang((int) $validated['user_id']);

        return array_merge($validated, [
            'mandor_id' => $this->user()->id,
            'proyek_id' => $penempatan->proyek->id,
            'total_jam' => $this->hitungTotalJam($validated['jam_mulai'], $validated['jam_selesai']),
        ]);
    }

    public function index()
    {
        $this->cekAkses();

        $lemburs = $this->lemburMandor()
            ->with(['user', 'mandor', 'proyek'])
            ->latest()
            ->paginate(10);

        return view('pages.lembur.index', compact('lemburs'));
    }

    public function create()
    {
        $this->cekAkses();

        return view('pages.lembur.add', $this->getData());
    }

    public function store(Request $request)
    {
        $this->cekAkses();

        Lembur::create($this->dataValid($request));

        return redirect()
            ->route('lemburs.index')
            ->with('success', 'Data lembur berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $this->cekAkses();

        $lembur = $this->lemburMandor()->with(['user', 'mandor', 'proyek'])->findOrFail($id);

        $data = $this->getData();

        // Masukkan akun lama jika penempatannya sudah tidak aktif.
        if (!$data['tukangs']->contains('user_id', $lembur->user_id)) {
            $tukangLama = Tukang::with(['user', 'proyek'])
                ->where('user_id', $lembur->user_id)
                ->first();

            if ($tukangLama) {
                $data['tukangs']->push($tukangLama);
            }
        }

        return view('pages.lembur.edit', array_merge($data, compact('lembur')));
    }

    public function update(Request $request, $id)
    {
        $this->cekAkses();

        $lembur = $this->lemburMandor()->findOrFail($id);
        $lembur->update($this->dataValid($request));

        return redirect()
            ->route('lemburs.index')
            ->with('success', 'Data lembur berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->cekAkses();

        $this->lemburMandor()->findOrFail($id)->delete();

        return redirect()
            ->route('lemburs.index')
            ->with('success', 'Data lembur berhasil dihapus.');
    }
}
