<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use App\Models\Tukang;
use App\Models\User;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TukangController extends Controller
{
    public function index()
    {
        $tukangs = Tukang::with(['proyek', 'user'])
            ->latest()
            ->paginate(10);

        return view('pages.tukang.index', compact('tukangs'));
    }

    // Halaman "Data Saya" untuk tukang yang login
    public function dataSaya()
    {
        $tukang = $this->tukangLogin();

        return view('pages.tukang.data-saya', compact('tukang'));
    }

    // Tampilkan QR proyek tempat tukang ditugaskan
    public function showQrSaya()
    {
        return $this->qrProyekSaya('showQr');
    }

    // Download QR proyek tempat tukang ditugaskan
    public function downloadQrSaya()
    {
        return $this->qrProyekSaya('downloadQr');
    }

    /**
     * Data tukang milik akun yang sedang login.
     * ID tidak diambil dari URL, jadi tukang tidak bisa melihat data orang lain.
     */
    private function tukangLogin(): ?Tukang
    {
        $user = auth()->user();

        abort_unless($user?->role === 'tukang', 403, 'Anda tidak memiliki akses.');

        return Tukang::with(['user', 'proyek'])
            ->where('user_id', $user->id)
            ->first();
    }

    /**
     * Memakai method QR milik ProyekController agar isi QR
     * sama persis dengan QR proyek yang dibuat admin.
     */
    private function qrProyekSaya(string $method)
    {
        $tukang = $this->tukangLogin();

        abort_unless(
            $tukang && $tukang->status === 'aktif' && $tukang->proyek,
            404,
            'QR proyek tidak tersedia.'
        );

        return app()->call(
            [app(ProyekController::class), $method],
            ['proyek' => $tukang->proyek]
        );
    }

    public function create()
    {
        $users = User::where('role', 'tukang')
            ->whereNotIn(
                'id',
                Tukang::whereNotNull('user_id')->pluck('user_id')
            )
            ->orderBy('name')
            ->get();

        $proyeks = Proyek::where('status_proyek', 'aktif')
            ->orderBy('nama_proyek')
            ->get();

        return view('pages.tukang.add', compact('users', 'proyeks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where(
                    fn($query) => $query->where('role', 'tukang')
                ),
                Rule::unique('tukangs', 'user_id'),
            ],
            'proyek_id' => 'required|exists:proyeks,id',
            'upah_harian' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,tidak_aktif',
        ], [
            'user_id.required' => 'Akun tukang wajib dipilih.',
            'user_id.exists' => 'Akun yang dipilih bukan user dengan role tukang.',
            'user_id.unique' => 'Akun tukang ini sudah terdaftar.',
            'proyek_id.required' => 'Proyek wajib dipilih.',
            'proyek_id.exists' => 'Proyek tidak ditemukan.',
            'upah_harian.required' => 'Upah harian wajib diisi.',
            'upah_harian.numeric' => 'Upah harian harus berupa angka.',
            'upah_harian.min' => 'Upah harian tidak boleh kurang dari 0.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        DB::transaction(function () use ($validated) {
            User::where('role', 'tukang')
                ->findOrFail($validated['user_id']);

            Tukang::create([
                'user_id' => $validated['user_id'],
                'proyek_id' => $validated['proyek_id'],
                'upah_harian' => $validated['upah_harian'],
                'status' => $validated['status'],
                'kode_qr' => (string) Str::uuid(),
            ]);
        });

        return redirect()
            ->route('tukangs.index')
            ->with('success', 'Data tukang berhasil ditambahkan.');
    }

    public function edit(Tukang $tukang)
    {
        $users = User::where('role', 'tukang')
            ->where(function ($query) use ($tukang) {
                $query->whereNotIn(
                    'id',
                    Tukang::whereNotNull('user_id')
                        ->where('id', '!=', $tukang->id)
                        ->pluck('user_id')
                );

                $query->orWhere('id', $tukang->user_id);
            })
            ->orderBy('name')
            ->get();

        $proyeks = Proyek::orderBy('nama_proyek')->get();

        return view('pages.tukang.edit', compact(
            'tukang',
            'users',
            'proyeks'
        ));
    }

    public function update(Request $request, Tukang $tukang)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where(
                    fn($query) => $query->where('role', 'tukang')
                ),
                Rule::unique('tukangs', 'user_id')->ignore($tukang->id),
            ],
            'proyek_id' => 'required|exists:proyeks,id',
            'upah_harian' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,tidak_aktif',
        ], [
            'user_id.required' => 'Akun tukang wajib dipilih.',
            'user_id.exists' => 'Akun yang dipilih bukan user dengan role tukang.',
            'user_id.unique' => 'Akun tukang ini sudah digunakan.',
            'proyek_id.required' => 'Proyek wajib dipilih.',
            'proyek_id.exists' => 'Proyek tidak ditemukan.',
            'upah_harian.required' => 'Upah harian wajib diisi.',
            'upah_harian.numeric' => 'Upah harian harus berupa angka.',
            'upah_harian.min' => 'Upah harian tidak boleh kurang dari 0.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        DB::transaction(function () use ($validated, $tukang) {
            User::where('role', 'tukang')
                ->findOrFail($validated['user_id']);

            $tukang->update([
                'user_id' => $validated['user_id'],
                'proyek_id' => $validated['proyek_id'],
                'upah_harian' => $validated['upah_harian'],
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('tukangs.index')
            ->with('success', 'Data tukang berhasil diperbarui.');
    }

    public function destroy(Tukang $tukang)
    {
        $tukang->delete();

        return redirect()
            ->route('tukangs.index')
            ->with('success', 'Data tukang berhasil dihapus.');
    }

    public function showQr(Tukang $tukang)
    {
        $builder = new Builder(
            writer: new PngWriter(),
            data: $tukang->kode_qr,
            size: 400,
            margin: 10
        );

        return response($builder->build()->getString())
            ->header('Content-Type', 'image/png');
    }

    public function downloadQr(Tukang $tukang)
    {
        $builder = new Builder(
            writer: new PngWriter(),
            data: $tukang->kode_qr,
            size: 800,
            margin: 20
        );

        $namaTukang = $tukang->user?->name ?? 'Tukang';

        $namaFile = 'QR-' . Str::slug($namaTukang)
            . '-' . $tukang->kode_qr . '.png';

        return response($builder->build()->getString())
            ->header('Content-Type', 'image/png')
            ->header(
                'Content-Disposition',
                'attachment; filename="' . $namaFile . '"'
            );
    }
}
