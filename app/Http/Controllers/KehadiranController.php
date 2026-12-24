<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Tukang;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KehadiranController extends Controller
{
    private function isAdmin(): bool
    {
        return Auth::guard('web')->check()
            && Auth::guard('web')->user()->role === 'admin';
    }

    private function isMandor(): bool
    {
        return Auth::guard('web')->check()
            && Auth::guard('web')->user()->role === 'mandor';
    }

    private function isTukang(): bool
    {
        return Auth::guard('tukang')->check();
    }

    private function cekAkses(): void
    {
        abort_unless(
            $this->isAdmin() || $this->isMandor() || $this->isTukang(),
            403,
            'Anda tidak memiliki akses.'
        );
    }

    private function getData(): array
    {
        $tukangLogin = Auth::guard('tukang')->user();

        $proyeks = Proyek::query()
            ->when($tukangLogin, fn($q) => $q->where('id', $tukangLogin->proyek_id))
            ->when($this->isMandor(), fn($q) => $q->where('mandor_id', Auth::guard('web')->id()))
            ->get();

        $tukangs = Tukang::whereIn('proyek_id', $proyeks->pluck('id'))
            ->when($tukangLogin, fn($q) => $q->where('id', $tukangLogin->id))
            ->orderBy('nama_tukang')
            ->get();

        return compact('tukangs', 'proyeks');
    }

    private function cariTukang($id): array
    {
        $tukang = Tukang::findOrFail($id);

        // Tukang hanya boleh melakukan absensi dirinya sendiri.
        if ($this->isTukang()) {

            abort_unless(
                $tukang->id === Auth::guard('tukang')->id(),
                403,
                'Anda tidak dapat melakukan absensi atas nama Tukang lain.'
            );

            abort_unless($tukang->status === 'aktif', 403, 'Akun Tukang tidak aktif.');

            $proyek = Proyek::where('id', $tukang->proyek_id)
                ->where('status_proyek', 'aktif')
                ->firstOrFail();

            return [$tukang, $proyek];
        }

        $this->cekAkses();

        $proyek = Proyek::where('id', $tukang->proyek_id)
            ->when($this->isMandor(), function ($query) {
                $query->where('mandor_id', Auth::guard('web')->id());
            })
            ->firstOrFail();

        return [$tukang, $proyek];
    }

    private function hitungJarak($lat1, $lon1, $lat2, $lon2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1))
            * cos(deg2rad($lat2))
            * sin($dLon / 2) ** 2;

        return 2 * 6371000 * asin(min(1, sqrt($a)));
    }

    private function aksiBerikutnya($kehadiran): string
    {
        if (!$kehadiran) {
            return 'masuk';
        }

        $bekerja = in_array($kehadiran->status_kehadiran, ['Hadir', 'Terlambat']);

        return $bekerja && !$kehadiran->jam_keluar ? 'keluar' : 'selesai';
    }

    public function index()
    {
        $this->cekAkses();

        $query = Kehadiran::with(['tukang', 'proyek']);

        if ($this->isTukang()) {
            $query->where('tukang_id', Auth::guard('tukang')->id());
        } elseif ($this->isMandor()) {
            $query->whereHas('proyek', function ($q) {
                $q->where('mandor_id', Auth::guard('web')->id());
            });
        }

        $kehadirans = $query->latest('tanggal')->paginate(10);

        return view('pages.kehadiran.index', compact('kehadirans'));
    }

    public function create()
    {
        $this->cekAkses();

        return view('pages.kehadiran.add');
    }

    public function checkout()
    {
        // Form yang sama otomatis menampilkan CHECK IN atau CHECK OUT.
        return redirect()->route('kehadirans.create');
    }

    public function verifikasiQr(Request $request)
    {
        $request->validate([
            'kode_qr' => 'required|string|max:255',
        ]);

        $query = Proyek::where('kode_qr', trim($request->kode_qr))
            ->where('status_proyek', 'aktif');

        if ($this->isTukang()) {

            $tukangLogin = Auth::guard('tukang')->user();

            if ($tukangLogin->status !== 'aktif') {
                return response()->json(['message' => 'Akun Tukang tidak aktif.'], 403);
            }

            $query->where('id', $tukangLogin->proyek_id);
        } elseif ($this->isMandor()) {
            $query->where('mandor_id', Auth::guard('web')->id());
        } elseif (!$this->isAdmin()) {
            return response()->json(['message' => 'Anda tidak memiliki akses.'], 403);
        }

        $proyek = $query->first();

        if (!$proyek) {
            return response()->json([
                'message' => 'QR Code tidak cocok dengan proyek aktif atau bukan proyek penempatan Anda.',
            ], 422);
        }

        $tukangs = Tukang::where('proyek_id', $proyek->id)
            ->where('status', 'aktif')
            ->when($this->isTukang(), function ($q) {
                $q->where('id', Auth::guard('tukang')->id());
            })
            ->orderBy('nama_tukang')
            ->get(['id', 'nama_tukang']);

        $hariIni = Kehadiran::whereIn('tukang_id', $tukangs->pluck('id'))
            ->whereDate('tanggal', now()->toDateString())
            ->get()
            ->keyBy('tukang_id');

        return response()->json([
            'proyek' => $proyek->only(['nama_proyek', 'latitude', 'longitude', 'radius']),
            'tukangs' => $tukangs->map(function ($tukang) use ($hariIni) {
                $kehadiran = $hariIni->get($tukang->id);

                return [
                    'id' => $tukang->id,
                    'nama' => $tukang->nama_tukang,
                    'aksi' => $this->aksiBerikutnya($kehadiran),
                    'jam_masuk' => substr($kehadiran->jam_absen ?? '', 0, 5),
                ];
            })->values(),
        ]);
    }

    public function store(Request $request)
    {
        $this->cekAkses();

        $validated = $request->validate([
            'kode_qr' => 'required|string|max:255',
            'tukang_id' => 'required|exists:tukangs,id',
            'aksi' => 'required|in:masuk,keluar',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'status_kehadiran' => 'required_if:aksi,masuk|nullable|in:Hadir,Terlambat,Izin,Sakit,Alpha',
        ]);

        if ($this->isTukang()) {
            $validated['tukang_id'] = Auth::guard('tukang')->id();
        }

        [$tukang, $proyek] = $this->cariTukang($validated['tukang_id']);

        if ($proyek->kode_qr !== trim($validated['kode_qr'])) {
            return back()->withInput()->withErrors([
                'kode_qr' => 'QR Code tidak sesuai dengan proyek Tukang.',
            ]);
        }

        if ($proyek->latitude === null || $proyek->longitude === null) {
            return back()->withInput()->withErrors([
                'latitude' => 'Lokasi proyek belum ditentukan.',
            ]);
        }

        $jarak = $this->hitungJarak(
            (float) $validated['latitude'],
            (float) $validated['longitude'],
            (float) $proyek->latitude,
            (float) $proyek->longitude
        );

        if ($jarak > (float) $proyek->radius) {
            return back()->withInput()->withErrors([
                'latitude' => 'Anda berada di luar radius proyek. Jarak Anda sekitar ' . round($jarak) . ' meter.',
            ]);
        }

        return $validated['aksi'] === 'masuk'
            ? $this->checkIn($validated, $tukang, $proyek)
            : $this->checkOutSimpan($validated, $tukang);
    }

    private function checkIn(array $data, Tukang $tukang, Proyek $proyek)
    {
        return DB::transaction(function () use ($data, $tukang, $proyek) {

            $sudahAbsen = Kehadiran::where('tukang_id', $tukang->id)
                ->whereDate('tanggal', now()->toDateString())
                ->lockForUpdate()
                ->exists();

            if ($sudahAbsen) {
                return back()->withInput()->withErrors([
                    'tukang_id' => 'Tukang sudah melakukan absensi masuk hari ini.',
                ]);
            }

            Kehadiran::create([
                'tukang_id' => $tukang->id,
                'proyek_id' => $proyek->id,
                'tanggal' => now()->toDateString(),
                'jam_absen' => now()->format('H:i:s'),
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'status_kehadiran' => $data['status_kehadiran'],
            ]);

            return redirect()
                ->route('kehadirans.index')
                ->with('success', 'Absensi masuk berhasil disimpan.');
        });
    }

    private function checkOutSimpan(array $data, Tukang $tukang)
    {
        $kehadiran = Kehadiran::where('tukang_id', $tukang->id)
            ->whereDate('tanggal', now()->toDateString())
            ->first();

        $pesan = match (true) {
            !$kehadiran => 'Tukang belum melakukan absensi masuk.',
            !in_array($kehadiran->status_kehadiran, ['Hadir', 'Terlambat'])
            => 'Absensi pulang tidak tersedia untuk status kehadiran ini.',
            (bool) $kehadiran->jam_keluar => 'Tukang sudah melakukan absensi pulang.',
            default => null,
        };

        if ($pesan) {
            return back()->withInput()->withErrors(['tukang_id' => $pesan]);
        }

        $kehadiran->update([
            'jam_keluar' => now()->format('H:i:s'),
            'latitude_keluar' => $data['latitude'],
            'longitude_keluar' => $data['longitude'],
        ]);

        return redirect()
            ->route('kehadirans.index')
            ->with('success', 'Absensi pulang berhasil disimpan.');
    }

    private function cariKehadiran($id): Kehadiran
    {
        abort_unless($this->isAdmin() || $this->isMandor(), 403, 'Anda tidak memiliki akses.');

        return Kehadiran::with(['tukang', 'proyek'])
            ->when($this->isMandor(), function ($query) {
                $query->whereHas('proyek', function ($q) {
                    $q->where('mandor_id', Auth::guard('web')->id());
                });
            })
            ->findOrFail($id);
    }

    public function edit($id)
    {
        $kehadiran = $this->cariKehadiran($id);

        return view(
            'pages.kehadiran.edit',
            array_merge($this->getData(), compact('kehadiran'))
        );
    }

    public function update(Request $request, $id)
    {
        $kehadiran = $this->cariKehadiran($id);

        $validated = $request->validate([
            'tukang_id' => 'required|exists:tukangs,id',
            'tanggal' => 'required|date',
            'jam_absen' => 'required|date_format:H:i',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status_kehadiran' => 'required|in:Hadir,Terlambat,Izin,Sakit,Alpha',
        ]);

        $tukang = Tukang::where('id', $validated['tukang_id'])
            ->when($this->isMandor(), function ($query) {
                $query->whereHas('proyek', function ($q) {
                    $q->where('mandor_id', Auth::guard('web')->id());
                });
            })
            ->firstOrFail();

        $sudahAbsen = Kehadiran::where('tukang_id', $tukang->id)
            ->whereDate('tanggal', $validated['tanggal'])
            ->where('id', '!=', $kehadiran->id)
            ->exists();

        if ($sudahAbsen) {
            return back()->withInput()->withErrors([
                'tukang_id' => 'Tukang ini sudah memiliki data kehadiran pada tanggal tersebut.',
            ]);
        }

        $kehadiran->update([
            'tukang_id' => $tukang->id,
            'proyek_id' => $tukang->proyek_id,
            'tanggal' => $validated['tanggal'],
            'jam_absen' => $validated['jam_absen'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'status_kehadiran' => $validated['status_kehadiran'],
        ]);

        return redirect()
            ->route('kehadirans.index')
            ->with('success', 'Data kehadiran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->cariKehadiran($id)->delete();

        return redirect()
            ->route('kehadirans.index')
            ->with('success', 'Data kehadiran berhasil dihapus.');
    }
}
