<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Cabang;
use App\Models\Meja;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MejaController extends Controller
{
    public function index(Request $request): View
    {
        $cabangId = $request->query('cabang_id');
        $area = $request->query('area');

        $cabangList = Cabang::orderBy('nama_cabang')->get();

        $mejaList = Meja::with('cabang')
            ->when($cabangId, fn ($q) => $q->where('cabang_id', $cabangId))
            ->when(in_array($area, ['indoor', 'outdoor'], true), fn ($q) => $q->where('area', $area))
            ->orderBy('cabang_id')
            ->orderBy('area')
            ->orderBy('nomor_meja')
            ->get();

        return view('owner.meja.index', compact('mejaList', 'cabangList', 'cabangId', 'area'));
    }

    public function create(): View
    {
        $meja = new Meja(['area' => 'indoor', 'aktif' => true]);
        $cabangList = Cabang::where('aktif', true)->orderBy('nama_cabang')->get();

        return view('owner.meja.form', compact('meja', 'cabangList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cabang_id' => ['required', 'exists:cabang,id'],
            'nomor_meja' => [
                'required',
                'string',
                'max:15',
                Rule::unique('meja', 'nomor_meja')->where(fn ($q) => $q->where('cabang_id', $request->input('cabang_id'))),
            ],
            'area' => ['required', Rule::in(['indoor', 'outdoor'])],
            'kode_qr' => ['nullable', 'string', 'max:100', 'unique:meja,kode_qr'],
        ], [
            'nomor_meja.unique' => 'Nomor meja sudah ada pada cabang tersebut.',
            'kode_qr.unique' => 'Kode QR sudah digunakan oleh meja lain.',
        ]);

        $nomorMeja = strtoupper(trim($validated['nomor_meja']));
        $kodeQr = $request->filled('kode_qr')
            ? strtoupper(trim($validated['kode_qr']))
            : $this->generateUniqueKodeQr((int) $validated['cabang_id'], $nomorMeja);

        Meja::create([
            'cabang_id' => $validated['cabang_id'],
            'nomor_meja' => $nomorMeja,
            'area' => $validated['area'],
            'kode_qr' => $kodeQr,
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()
            ->route('owner.meja.index')
            ->with('success', 'Meja berhasil ditambahkan beserta kode QR.');
    }

    public function edit(Meja $meja): View
    {
        $cabangList = Cabang::orderBy('nama_cabang')->get();

        return view('owner.meja.form', compact('meja', 'cabangList'));
    }

    public function update(Request $request, Meja $meja): RedirectResponse
    {
        $validated = $request->validate([
            'cabang_id' => ['required', 'exists:cabang,id'],
            'nomor_meja' => [
                'required',
                'string',
                'max:15',
                Rule::unique('meja', 'nomor_meja')
                    ->where(fn ($q) => $q->where('cabang_id', $request->input('cabang_id')))
                    ->ignore($meja->id),
            ],
            'area' => ['required', Rule::in(['indoor', 'outdoor'])],
            'kode_qr' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('meja', 'kode_qr')->ignore($meja->id),
            ],
        ], [
            'nomor_meja.unique' => 'Nomor meja sudah ada pada cabang tersebut.',
            'kode_qr.unique' => 'Kode QR sudah digunakan oleh meja lain.',
        ]);

        $nomorMeja = strtoupper(trim($validated['nomor_meja']));
        $kodeQr = $request->filled('kode_qr')
            ? strtoupper(trim($validated['kode_qr']))
            : $meja->kode_qr;

        $meja->update([
            'cabang_id' => $validated['cabang_id'],
            'nomor_meja' => $nomorMeja,
            'area' => $validated['area'],
            'kode_qr' => $kodeQr,
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()
            ->route('owner.meja.index')
            ->with('success', 'Data meja berhasil diperbarui.');
    }

    public function destroy(Meja $meja): RedirectResponse
    {
        try {
            $meja->delete();
        } catch (QueryException) {
            return back()->withErrors([
                'meja' => 'Meja tidak dapat dihapus karena masih terkait dengan data pesanan. Nonaktifkan statusnya saja.',
            ]);
        }

        return redirect()
            ->route('owner.meja.index')
            ->with('success', 'Meja berhasil dihapus.');
    }

    public function printQr(Request $request): View
    {
        $cabangId = $request->query('cabang_id');

        $mejaList = Meja::with('cabang')
            ->where('aktif', true)
            ->when($cabangId, fn ($q) => $q->where('cabang_id', $cabangId))
            ->orderBy('cabang_id')
            ->orderBy('area')
            ->orderBy('nomor_meja')
            ->get();

        return view('owner.meja.print-qr', compact('mejaList'));
    }

    private function generateUniqueKodeQr(int $cabangId, string $nomorMeja): string
    {
        $cabangKode = Cabang::whereKey($cabangId)->value('kode_cabang') ?? 'WS';
        $cleanCabang = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $cabangKode));
        $cleanNomor = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $nomorMeja));

        $base = "QR-{$cleanCabang}-{$cleanNomor}";
        $candidate = $base;

        while (Meja::where('kode_qr', $candidate)->exists()) {
            $candidate = $base . '-' . strtoupper(Str::random(4));
        }

        return $candidate;
    }
}