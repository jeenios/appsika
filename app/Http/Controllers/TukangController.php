<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use App\Models\Tukang;
use App\Models\User;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class TukangController extends Controller
{
    public function index()
    {
        $tukangs = Tukang::with('proyek')
            ->latest()
            ->paginate(10);

        return view('pages.tukang.index', compact('tukangs'));
    }

    public function create()
    {
        $proyeks = Proyek::where('status_proyek', 'aktif')
            ->orderBy('nama_proyek')
            ->get();

        return view('pages.tukang.add', compact('proyeks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tukang' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:tukangs,email',
                'unique:users,email',
            ],

            'password' => 'required|string|min:8',

            'proyek_id' => 'required|exists:proyeks,id',
            'upah_harian' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,tidak_aktif',
        ], [
            'nama_tukang.required' => 'Nama tukang wajib diisi.',
            'nama_tukang.max' => 'Nama tukang maksimal 255 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',

            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',

            'proyek_id.required' => 'Proyek wajib dipilih.',
            'proyek_id.exists' => 'Proyek yang dipilih tidak ditemukan.',

            'upah_harian.required' => 'Upah harian wajib diisi.',
            'upah_harian.numeric' => 'Upah harian harus berupa angka.',
            'upah_harian.min' => 'Upah harian tidak boleh kurang dari 0.',

            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',
        ]);

        // Hash password sebelum disimpan
        $validated['password'] = Hash::make($validated['password']);

        Tukang::create($validated);

        return redirect()
            ->route('tukangs.index')
            ->with('success', 'Data tukang berhasil ditambahkan.');
    }

    public function edit(Tukang $tukang)
    {
        $proyeks = Proyek::orderBy('nama_proyek')
            ->get();

        return view('pages.tukang.edit', compact('tukang', 'proyeks'));
    }

    public function update(Request $request, Tukang $tukang)
    {
        $validated = $request->validate([
            'nama_tukang' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('tukangs', 'email')->ignore($tukang->id),
                Rule::unique('users', 'email'),
            ],

            'password' => 'nullable|string|min:8',

            'proyek_id' => 'required|exists:proyeks,id',
            'upah_harian' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,tidak_aktif',
        ], [
            'nama_tukang.required' => 'Nama tukang wajib diisi.',
            'nama_tukang.max' => 'Nama tukang maksimal 255 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',

            'password.min' => 'Password minimal 8 karakter.',

            'proyek_id.required' => 'Proyek wajib dipilih.',
            'proyek_id.exists' => 'Proyek yang dipilih tidak ditemukan.',

            'upah_harian.required' => 'Upah harian wajib diisi.',
            'upah_harian.numeric' => 'Upah harian harus berupa angka.',
            'upah_harian.min' => 'Upah harian tidak boleh kurang dari 0.',

            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',
        ]);

        // Jika password kosong, gunakan password lama
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $tukang->update($validated);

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

        $namaFile = 'QR-' . Str::slug($tukang->nama_tukang) . '-' . $tukang->kode_qr . '.png';

        return response($builder->build()->getString())
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="' . $namaFile . '"');
    }
}
