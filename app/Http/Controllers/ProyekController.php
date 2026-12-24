<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class ProyekController extends Controller
{
    public function index()
    {
        $proyeks = Proyek::with('mandor')->latest()->paginate(10);

        return view('pages.proyek.index', compact('proyeks'));
    }

    public function create()
    {
        $mandors = User::where('role', 'mandor')->orderBy('name')->get();

        return view('pages.proyek.add', compact('mandors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mandor_id' => 'required|exists:users,id',
            'nama_proyek' => 'required|string|max:255',
            'alamat_proyek' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'radius' => 'required|numeric|min:1',
            'status_proyek' => 'required|in:aktif,tidak_aktif',
        ]);

        do {
            $kodeQr = 'PRY-' . strtoupper(Str::random(8));
        } while (Proyek::where('kode_qr', $kodeQr)->exists());

        $validated['kode_qr'] = $kodeQr;

        Proyek::create($validated);

        return redirect()->route('proyeks.index')
            ->with('success', 'Proyek berhasil ditambahkan.');
    }

    public function edit(Proyek $proyek)
    {
        $mandors = User::where('role', 'mandor')
            ->orderBy('name')
            ->get();

        return view('pages.proyek.edit', compact('proyek', 'mandors'));
    }

    public function update(Request $request, Proyek $proyek)
    {
        $validated = $request->validate([
            'mandor_id' => 'required|exists:users,id',
            'nama_proyek' => 'required|string|max:255',
            'alamat_proyek' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'radius' => 'required|numeric|min:1',
            'status_proyek' => 'required|in:aktif,tidak_aktif',
        ]);

        $proyek->update($validated);

        return redirect()->route('proyeks.index')
            ->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Proyek $proyek)
    {
        $proyek->delete();

        return redirect()->route('pages.proyek.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }

    // Menampilkan QR Code
    public function showQr(Proyek $proyek)
    {
        $result = $this->buatQr($proyek->kode_qr, 400, 10);

        return response($result->getString())
            ->header('Content-Type', $result->getMimeType());
    }

    // Download QR Code
    public function downloadQr(Proyek $proyek)
    {
        $result = $this->buatQr($proyek->kode_qr, 800, 20);

        return response($result->getString())
            ->header('Content-Type', $result->getMimeType())
            ->header('Content-Disposition', 'attachment; filename="QR-' . $proyek->kode_qr . '.png"');
    }

    private function buatQr(string $data, int $size, int $margin)
    {
        $builder = new Builder(
            writer: new PngWriter(),
            data: $data,
            size: $size,
            margin: $margin,
        );

        return $builder->build();
    }
}
