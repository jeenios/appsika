<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Tukang;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AbsensiPublikController extends Controller
{
    // Halaman absensi publik.
    public function index()
    {
        $tukangs = Tukang::with('proyek')
            ->orderBy('nama_tukang')
            ->get();

        return view('pages.absensi-publik.index', compact('tukangs'));
    }


    // Proses absensi tukang tanpa login.
    public function store(Request $request)
    {
        $request->validate([
            'tukang_id' => 'required|exists:tukangs,id',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ], [
            'tukang_id.required' => 'Silakan pilih nama tukang.',
            'tukang_id.exists' => 'Nama tukang tidak ditemukan.',
            'latitude.required' => 'Lokasi GPS belum diambil.',
            'longitude.required' => 'Lokasi GPS belum diambil.',
        ]);

        $tukang = Tukang::findOrFail($request->tukang_id);

        // Pastikan tukang mempunyai proyek.
        if (!$tukang->proyek_id) {
            throw ValidationException::withMessages([
                'tukang_id' => 'Tukang belum memiliki proyek.',
            ]);
        }

        $proyek = Proyek::find($tukang->proyek_id);

        if (!$proyek) {
            throw ValidationException::withMessages([
                'tukang_id' => 'Data proyek tukang tidak ditemukan.',
            ]);
        }

        // Pastikan koordinat dan radius proyek tersedia.
        if (
            !is_numeric($proyek->latitude) ||
            !is_numeric($proyek->longitude) ||
            !is_numeric($proyek->radius) ||
            $proyek->radius <= 0
        ) {
            throw ValidationException::withMessages([
                'tukang_id' => 'Lokasi atau radius proyek belum dikonfigurasi.',
            ]);
        }

        // Tanggal dan jam menggunakan waktu server.
        $waktuSekarang = Carbon::now();

        $tanggal = $waktuSekarang->toDateString();
        $jamAbsen = $waktuSekarang->format('H:i:s');

        // Cegah absensi ganda pada tanggal yang sama.
        $sudahAbsen = Kehadiran::where('tukang_id', $tukang->id)
            ->whereDate('tanggal', $tanggal)
            ->exists();

        if ($sudahAbsen) {
            throw ValidationException::withMessages([
                'tukang_id' => 'Anda sudah melakukan absensi hari ini.',
            ]);
        }

        // Hitung jarak GPS dengan koordinat proyek.
        $jarak = $this->hitungJarak(
            (float) $proyek->latitude,
            (float) $proyek->longitude,
            (float) $request->latitude,
            (float) $request->longitude
        );

        // Tolak jika berada di luar radius.
        if ($jarak > (float) $proyek->radius) {
            throw ValidationException::withMessages([
                'latitude' => 'Absensi ditolak. Lokasi Anda berada di luar radius proyek. Jarak Anda sekitar ' .
                    round($jarak) . ' meter, sedangkan radius proyek hanya ' .
                    $proyek->radius . ' meter.',
            ]);
        }

        // Status otomatis berdasarkan jam server.
        $status = $waktuSekarang->format('H:i:s') <= '07:15:00'
            ? 'Hadir'
            : 'Terlambat';

        try {
            DB::transaction(function () use (
                $tukang,
                $proyek,
                $tanggal,
                $jamAbsen,
                $request,
                $status
            ) {
                Kehadiran::create([
                    'tukang_id' => $tukang->id,
                    'proyek_id' => $proyek->id,
                    'tanggal' => $tanggal,
                    'jam_absen' => $jamAbsen,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'status_kehadiran' => $status,
                ]);
            });
        } catch (\Illuminate\Database\QueryException $e) {
            // Menangani kemungkinan dua permintaan absensi bersamaan.
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                throw ValidationException::withMessages([
                    'tukang_id' => 'Anda sudah melakukan absensi hari ini.',
                ]);
            }

            throw $e;
        }

        return redirect()
            ->route('absen-tukang')
            ->with('success', 'Absensi berhasil disimpan. Status kehadiran Anda: ' . $status);
    }

    /**
     * Menghitung jarak antara dua koordinat dalam meter.
     */
    private function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $radiusBumi = 6371000;

        $lat1 = deg2rad($lat1);
        $lat2 = deg2rad($lat2);

        $deltaLat = deg2rad($lat2 - $lat1);
        $deltaLon = deg2rad($lon2 - $lon1);

        $a = sin($deltaLat / 2) ** 2 +
            cos($lat1) * cos($lat2) *
            sin($deltaLon / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $radiusBumi * $c;
    }


    /**
     * Menampilkan riwayat absensi tukang.
     */
    public function riwayat($tukangId)
    {
        $tukang = Tukang::findOrFail($tukangId);

        $riwayat = DB::table('kehadirans')
            ->leftJoin('proyeks', 'kehadirans.proyek_id', '=', 'proyeks.id')
            ->where('kehadirans.tukang_id', $tukang->id)
            ->select(
                'kehadirans.tanggal',
                'kehadirans.jam_absen',
                'kehadirans.status_kehadiran',
                'proyeks.nama_proyek'
            )
            ->orderByDesc('kehadirans.tanggal')
            ->orderByDesc('kehadirans.jam_absen')
            ->paginate(10);

        return response()->json([
            'data' => $riwayat->getCollection()->map(function ($item) {
                return [
                    'tanggal' => Carbon::parse($item->tanggal)
                        ->translatedFormat('d F Y'),
                    'jam' => $item->jam_absen,
                    'status' => $item->status_kehadiran,
                    'proyek' => $item->nama_proyek ?? '-',
                ];
            }),
            'current_page' => $riwayat->currentPage(),
            'last_page' => $riwayat->lastPage(),
            'total' => $riwayat->total(),
        ]);
    }
}
