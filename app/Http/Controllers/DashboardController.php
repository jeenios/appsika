<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Proyek;
use App\Models\Tukang;
use App\Models\Kehadiran;
use App\Models\Lembur;
use App\Models\Penggajian;
use App\Models\PeriodeGaji;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Statistik utama
        $totalProyek = Proyek::count();

        $totalTukang = Tukang::count();

        $totalMandor = User::where('role', 'mandor')->count();

        $totalKehadiran = Kehadiran::whereDate(
            'tanggal',
            today()
        )->count();

        $totalLembur = Lembur::whereDate(
            'tanggal',
            today()
        )->count();

        $proyekAktif = Proyek::where(
            'status_proyek',
            'aktif'
        )->count();


        // Filter bulan dan tahun
        $bulan = $request->input('bulan', now()->month);
        $tahun = $request->input('tahun', now()->year);

        // Validasi filter
        $bulan = filter_var($bulan, FILTER_VALIDATE_INT);
        $tahun = filter_var($tahun, FILTER_VALIDATE_INT);

        if (!$bulan || $bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }

        if (!$tahun || $tahun < 2000 || $tahun > 2100) {
            $tahun = now()->year;
        }


        // Daftar tahun berdasarkan periode penggajian
        $daftarTahun = PeriodeGaji::query()
            ->selectRaw('YEAR(tanggal_mulai) as tahun')
            ->distinct()
            ->pluck('tahun')
            ->filter()
            ->toArray();

        $daftarTahun[] = now()->year;

        $daftarTahun = array_unique($daftarTahun);

        rsort($daftarTahun);


        // Pengeluaran berdasarkan periode penggajian
        $pengeluaran = Penggajian::query()
            ->join(
                'periode_gajis',
                'penggajians.periode_id',
                '=',
                'periode_gajis.id'
            )
            ->whereMonth('periode_gajis.tanggal_mulai', $bulan)
            ->whereYear('periode_gajis.tanggal_mulai', $tahun)
            ->selectRaw('
                COALESCE(SUM(penggajians.total_upah), 0) as total_upah,
                COALESCE(SUM(penggajians.upah_lembur), 0) as total_upah_lembur
            ')
            ->first();


        $pengeluaranUpah = $pengeluaran->total_upah ?? 0;

        $pengeluaranLembur = $pengeluaran->total_upah_lembur ?? 0;

        $totalPengeluaran = $pengeluaranUpah + $pengeluaranLembur;


        return view('pages.dashboard.index', [
            'totalProyek' => $totalProyek,
            'totalTukang' => $totalTukang,
            'totalMandor' => $totalMandor,
            'totalKehadiran' => $totalKehadiran,
            'totalLembur' => $totalLembur,
            'proyekAktif' => $proyekAktif,

            // Data pengeluaran
            'bulan' => $bulan,
            'tahun' => $tahun,
            'daftarTahun' => $daftarTahun,
            'pengeluaranUpah' => $pengeluaranUpah,
            'pengeluaranLembur' => $pengeluaranLembur,
            'totalPengeluaran' => $totalPengeluaran,
        ]);
    }
}
