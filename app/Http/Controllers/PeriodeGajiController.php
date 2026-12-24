<?php

namespace App\Http\Controllers;

use App\Models\PeriodeGaji;
use Illuminate\Http\Request;

class PeriodeGajiController extends Controller
{
    public function index()
    {
        $periodes = PeriodeGaji::latest()->paginate(10);

        return view('pages.periodegaji.index', compact('periodes'));
    }

    public function create()
    {
        return view('pages.periodegaji.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        PeriodeGaji::create($request->all());

        return redirect()
            ->route('periodegajis.index')
            ->with('success', 'Periode gaji berhasil ditambahkan.');
    }

    public function edit(PeriodeGaji $periode_gaji)
    {
        return view('pages.periodegaji.edit', [
            'periode' => $periode_gaji,
        ]);
    }

    public function update(Request $request, PeriodeGaji $periode_gaji)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $periode_gaji->update($request->all());

        return redirect()
            ->route('periodegajis.index')
            ->with('success', 'Periode gaji berhasil diperbarui.');
    }

    public function destroy(PeriodeGaji $periode_gaji)
    {
        if ($periode_gaji->penggajian()->exists()) {
            return redirect()
                ->route('periodegajis.index')
                ->with('error', 'Periode tidak dapat dihapus karena sudah digunakan pada data penggajian.');
        }

        $periode_gaji->delete();

        return redirect()
            ->route('periodegajis.index')
            ->with('success', 'Periode gaji berhasil dihapus.');
    }
}
