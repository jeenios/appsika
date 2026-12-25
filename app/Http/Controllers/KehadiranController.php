<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Proyek;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KehadiranController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | IDENTITAS LOGIN
    |--------------------------------------------------------------------------
    */

    private function user()
    {
        return Auth::guard('web')->user();
    }

    private function isAdmin(): bool
    {
        return $this->user()?->role === 'admin';
    }

    private function isMandor(): bool
    {
        return $this->user()?->role === 'mandor';
    }

    private function isTukang(): bool
    {
        return $this->user()?->role === 'tukang';
    }

    private function cekAkses(): void
    {
        abort_unless(
            $this->isAdmin() || $this->isMandor() || $this->isTukang(),
            403,
            'Anda tidak memiliki akses.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PROFIL TUKANG BERDASARKAN USER LOGIN
    |--------------------------------------------------------------------------
    |
    | Tabel tukangs tetap digunakan untuk menyimpan proyek dan upah.
    | Identitas akun diambil dari users.id melalui tukangs.user_id.
    |
    */

    private function tukangLogin()
    {
        abort_unless($this->isTukang(), 403);

        $tukang = DB::table('tukangs')
            ->where('user_id', $this->user()->id)
            ->where('status', 'aktif')
            ->first();

        abort_if(
            !$tukang,
            403,
            'Data penempatan tukang tidak ditemukan atau akun tidak aktif.'
        );

        return $tukang;
    }

    /*
    |--------------------------------------------------------------------------
    | DATA TUKANG DAN PROYEK
    |--------------------------------------------------------------------------
    */

    private function getData(): array
    {
        $tukangLogin = $this->isTukang()
            ? $this->tukangLogin()
            : null;

        $proyeks = Proyek::query()
            ->when(
                $tukangLogin,
                fn($q) => $q->where('id', $tukangLogin->proyek_id)
            )
            ->when(
                $this->isMandor(),
                fn($q) => $q->where('mandor_id', $this->user()->id)
            )
            ->get();

        $tukangs = DB::table('tukangs')
            ->join('users', 'users.id', '=', 'tukangs.user_id')
            ->whereIn('tukangs.proyek_id', $proyeks->pluck('id'))
            ->where('tukangs.status', 'aktif')
            ->where('users.role', 'tukang')
            ->when(
                $tukangLogin,
                fn($q) => $q->where('users.id', $this->user()->id)
            )
            ->orderBy('users.name')
            ->select([
                'users.id',
                'users.name as nama_tukang',
                'users.username',
                'tukangs.proyek_id',
            ])
            ->get();

        return compact('tukangs', 'proyeks');
    }

    /*
    |--------------------------------------------------------------------------
    | CARI DATA PENEMPATAN TUKANG
    |--------------------------------------------------------------------------
    */

    private function cariTukang($userId): array
    {
        $user = User::where('id', $userId)
            ->where('role', 'tukang')
            ->firstOrFail();

        if ($this->isTukang()) {
            abort_unless(
                (int) $user->id === (int) $this->user()->id,
                403,
                'Anda tidak dapat melakukan absensi atas nama tukang lain.'
            );
        }

        $tukang = DB::table('tukangs')
            ->where('user_id', $user->id)
            ->where('status', 'aktif')
            ->first();

        abort_if(
            !$tukang,
            403,
            'Data penempatan tukang tidak ditemukan atau tidak aktif.'
        );

        $proyek = Proyek::where('id', $tukang->proyek_id)
            ->where('status_proyek', 'aktif')
            ->when(
                $this->isMandor(),
                fn($q) => $q->where('mandor_id', $this->user()->id)
            )
            ->firstOrFail();

        return [$user, $tukang, $proyek];
    }

    /*
    |--------------------------------------------------------------------------
    | HITUNG JARAK GPS
    |--------------------------------------------------------------------------
    */

    private function hitungJarak(
        $lat1,
        $lon1,
        $lat2,
        $lon2
    ): float {
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1))
            * cos(deg2rad($lat2))
            * sin($dLon / 2) ** 2;

        return 2 * 6371000 * asin(min(1, sqrt($a)));
    }

    /*
    |--------------------------------------------------------------------------
    | MENENTUKAN AKSI BERIKUTNYA
    |--------------------------------------------------------------------------
    */

    private function aksiBerikutnya($kehadiran): string
    {
        if (!$kehadiran) {
            return 'masuk';
        }

        $bekerja = in_array(
            $kehadiran->status_kehadiran,
            ['Hadir', 'Terlambat']
        );

        return $bekerja && !$kehadiran->jam_keluar
            ? 'keluar'
            : 'selesai';
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX KEHADIRAN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $this->cekAkses();

        $query = Kehadiran::with(['user', 'proyek']);

        // Tukang hanya melihat kehadirannya sendiri.
        if ($this->isTukang()) {
            $query->where('user_id', $this->user()->id);
        }

        // Mandor hanya melihat kehadiran proyeknya.
        elseif ($this->isMandor()) {
            $query->whereHas('proyek', function ($q) {
                $q->where('mandor_id', $this->user()->id);
            });
        }

        $kehadirans = $query
            ->latest('tanggal')
            ->paginate(10);

        return view(
            'pages.kehadiran.index',
            compact('kehadirans')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH KEHADIRAN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $this->cekAkses();

        return view(
            'pages.kehadiran.add',
            $this->getData()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CHECKOUT
    |--------------------------------------------------------------------------
    */

    public function checkout()
    {
        $this->cekAkses();

        return redirect()->route('kehadirans.create');
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFIKASI QR PROYEK
    |--------------------------------------------------------------------------
    */

    public function verifikasiQr(Request $request)
    {
        $this->cekAkses();

        $request->validate([
            'kode_qr' => 'required|string|max:255',
        ]);

        $query = Proyek::where(
            'kode_qr',
            trim($request->kode_qr)
        )->where('status_proyek', 'aktif');

        if ($this->isTukang()) {
            $tukangLogin = $this->tukangLogin();

            $query->where(
                'id',
                $tukangLogin->proyek_id
            );
        } elseif ($this->isMandor()) {
            $query->where(
                'mandor_id',
                $this->user()->id
            );
        }

        $proyek = $query->first();

        if (!$proyek) {
            return response()->json([
                'message' => 'QR Code tidak sesuai dengan proyek penempatan atau proyek tidak aktif.',
            ], 422);
        }

        // Ambil akun tukang dari tabel users.
        $tukangs = DB::table('tukangs')
            ->join('users', 'users.id', '=', 'tukangs.user_id')
            ->where('tukangs.proyek_id', $proyek->id)
            ->where('tukangs.status', 'aktif')
            ->where('users.role', 'tukang')
            ->when(
                $this->isTukang(),
                fn($q) => $q->where('users.id', $this->user()->id)
            )
            ->select([
                'users.id',
                'users.name',
                'users.username',
            ])
            ->orderBy('users.name')
            ->get();

        $hariIni = Kehadiran::whereIn(
            'user_id',
            $tukangs->pluck('id')
        )
            ->whereDate('tanggal', now()->toDateString())
            ->get()
            ->keyBy('user_id');

        return response()->json([
            'proyek' => $proyek->only([
                'nama_proyek',
                'latitude',
                'longitude',
                'radius',
            ]),

            'tukangs' => $tukangs->map(function ($tukang) use ($hariIni) {

                $kehadiran = $hariIni->get($tukang->id);

                return [
                    'id' => $tukang->id,
                    'nama' => $tukang->name,
                    'aksi' => $this->aksiBerikutnya($kehadiran),
                    'jam_masuk' => substr(
                        $kehadiran->jam_absen ?? '',
                        0,
                        5
                    ),
                ];
            })->values(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN CHECK IN / CHECK OUT
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->cekAkses();

        $validated = $request->validate([
            'kode_qr' => 'required|string|max:255',

            'user_id' => $this->isTukang()
                ? 'nullable'
                : 'required|exists:users,id',

            'aksi' => 'required|in:masuk,keluar',

            'latitude' => 'required|numeric|between:-90,90',

            'longitude' => 'required|numeric|between:-180,180',

            'status_kehadiran' => 'required_if:aksi,masuk|nullable|in:Hadir,Terlambat,Izin,Sakit,Alpha',
        ]);

        // Jika login sebagai tukang, otomatis menggunakan ID akun sendiri.
        $userId = $this->isTukang()
            ? $this->user()->id
            : $validated['user_id'];

        [$user, $tukang, $proyek] = $this->cariTukang($userId);

        // Validasi QR.
        if ($proyek->kode_qr !== trim($validated['kode_qr'])) {
            return back()->withInput()->withErrors([
                'kode_qr' => 'QR Code tidak sesuai dengan proyek tukang.',
            ]);
        }

        // Validasi koordinat proyek.
        if (
            $proyek->latitude === null ||
            $proyek->longitude === null
        ) {
            return back()->withInput()->withErrors([
                'latitude' => 'Lokasi proyek belum ditentukan.',
            ]);
        }

        // Hitung jarak pengguna dari lokasi proyek.
        $jarak = $this->hitungJarak(
            (float) $validated['latitude'],
            (float) $validated['longitude'],
            (float) $proyek->latitude,
            (float) $proyek->longitude
        );

        // Tolak jika di luar radius.
        if ($jarak > (float) $proyek->radius) {
            return back()->withInput()->withErrors([
                'latitude' => 'Anda berada di luar radius proyek. Jarak sekitar '
                    . round($jarak) . ' meter.',
            ]);
        }

        return $validated['aksi'] === 'masuk'
            ? $this->checkIn($validated, $user, $proyek)
            : $this->checkOutSimpan($validated, $user);
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES CHECK IN
    |--------------------------------------------------------------------------
    */

    private function checkIn(
        array $data,
        User $user,
        Proyek $proyek
    ) {
        return DB::transaction(function () use ($data, $user, $proyek) {

            $sudahAbsen = Kehadiran::where('user_id', $user->id)
                ->whereDate('tanggal', now()->toDateString())
                ->lockForUpdate()
                ->exists();

            if ($sudahAbsen) {
                return back()->withInput()->withErrors([
                    'user_id' => 'Tukang sudah melakukan absensi masuk hari ini.',
                ]);
            }

            Kehadiran::create([
                'user_id' => $user->id,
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

    /*
    |--------------------------------------------------------------------------
    | PROSES CHECK OUT
    |--------------------------------------------------------------------------
    */

    private function checkOutSimpan(
        array $data,
        User $user
    ) {
        $kehadiran = Kehadiran::where('user_id', $user->id)
            ->whereDate('tanggal', now()->toDateString())
            ->first();

        $pesan = match (true) {

            !$kehadiran =>
            'Anda belum melakukan absensi masuk.',

            !in_array(
                $kehadiran->status_kehadiran,
                ['Hadir', 'Terlambat']
            ) =>
            'Absensi pulang tidak tersedia untuk status ini.',

            (bool) $kehadiran->jam_keluar =>
            'Anda sudah melakukan absensi pulang.',

            default => null,
        };

        if ($pesan) {
            return back()->withInput()->withErrors([
                'user_id' => $pesan,
            ]);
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

    /*
    |--------------------------------------------------------------------------
    | CARI DATA KEHADIRAN UNTUK ADMIN / MANDOR
    |--------------------------------------------------------------------------
    */

    private function cariKehadiran($id): Kehadiran
    {
        abort_unless(
            $this->isAdmin() || $this->isMandor(),
            403,
            'Anda tidak memiliki akses.'
        );

        return Kehadiran::with(['user', 'proyek'])
            ->when($this->isMandor(), function ($query) {
                $query->whereHas('proyek', function ($q) {
                    $q->where('mandor_id', $this->user()->id);
                });
            })
            ->findOrFail($id);
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT KEHADIRAN
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $kehadiran = $this->cariKehadiran($id);

        return view(
            'pages.kehadiran.edit',
            array_merge(
                $this->getData(),
                compact('kehadiran')
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE KEHADIRAN
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $kehadiran = $this->cariKehadiran($id);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam_absen' => 'required|date_format:H:i',

            'latitude' => 'nullable|numeric|between:-90,90',

            'longitude' => 'nullable|numeric|between:-180,180',

            'status_kehadiran' => 'required|in:Hadir,Terlambat,Izin,Sakit,Alpha',
        ]);

        // Pastikan akun merupakan tukang aktif.
        $user = User::where('id', $validated['user_id'])
            ->where('role', 'tukang')
            ->firstOrFail();

        // Pastikan tukang memiliki penempatan aktif.
        $tukang = DB::table('tukangs')
            ->where('user_id', $user->id)
            ->where('status', 'aktif')
            ->first();

        if (!$tukang) {
            return back()->withInput()->withErrors([
                'user_id' => 'Akun tukang tidak memiliki penempatan proyek aktif.',
            ]);
        }

        // Pastikan proyek sesuai dengan akses mandor.
        $proyek = Proyek::where('id', $tukang->proyek_id)
            ->where('status_proyek', 'aktif')
            ->when(
                $this->isMandor(),
                fn($q) => $q->where('mandor_id', $this->user()->id)
            )
            ->first();

        if (!$proyek) {
            return back()->withInput()->withErrors([
                'user_id' => 'Tukang tidak berada pada proyek yang dapat Anda kelola.',
            ]);
        }

        // Cek duplikasi absensi.
        $sudahAbsen = Kehadiran::where('user_id', $user->id)
            ->whereDate('tanggal', $validated['tanggal'])
            ->where('id', '!=', $kehadiran->id)
            ->exists();

        if ($sudahAbsen) {
            return back()->withInput()->withErrors([
                'user_id' => 'Tukang sudah memiliki data kehadiran pada tanggal tersebut.',
            ]);
        }

        $kehadiran->update([
            'user_id' => $user->id,
            'proyek_id' => $proyek->id,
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

    /*
    |--------------------------------------------------------------------------
    | HAPUS KEHADIRAN
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $this->cariKehadiran($id)->delete();

        return redirect()
            ->route('kehadirans.index')
            ->with('success', 'Data kehadiran berhasil dihapus.');
    }
}
