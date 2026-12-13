<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Cabang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CabangController extends Controller
{
    public function index(): View
    {
        $cabangList = Cabang::withCount(['meja', 'users'])
            ->orderBy('kode_cabang')
            ->get();

        return view('owner.cabang.index', compact('cabangList'));
    }

    public function create(): View
    {
        $cabang = new Cabang(['aktif' => true]);

        return view('owner.cabang.form', compact('cabang'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_cabang' => ['required', 'string', 'max:20', 'unique:cabang,kode_cabang'],
            'nama_cabang' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
        ], [
            'kode_cabang.required' => 'Kode cabang wajib diisi.',
            'kode_cabang.unique' => 'Kode cabang sudah digunakan.',
            'nama_cabang.required' => 'Nama cabang wajib diisi.',
            'alamat.required' => 'Alamat cabang wajib diisi.',
        ]);

        Cabang::create([
            'kode_cabang' => strtoupper(trim($validated['kode_cabang'])),
            'nama_cabang' => trim($validated['nama_cabang']),
            'alamat' => trim($validated['alamat']),
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()
            ->route('owner.cabang.index')
            ->with('success', 'Cabang berhasil ditambahkan.');
    }

    public function edit(Cabang $cabang): View
    {
        return view('owner.cabang.form', compact('cabang'));
    }

    public function update(Request $request, Cabang $cabang): RedirectResponse
    {
        $validated = $request->validate([
            'kode_cabang' => [
                'required',
                'string',
                'max:20',
                Rule::unique('cabang', 'kode_cabang')->ignore($cabang->id),
            ],
            'nama_cabang' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
        ], [
            'kode_cabang.required' => 'Kode cabang wajib diisi.',
            'kode_cabang.unique' => 'Kode cabang sudah digunakan.',
            'nama_cabang.required' => 'Nama cabang wajib diisi.',
            'alamat.required' => 'Alamat cabang wajib diisi.',
        ]);

        $cabang->update([
            'kode_cabang' => strtoupper(trim($validated['kode_cabang'])),
            'nama_cabang' => trim($validated['nama_cabang']),
            'alamat' => trim($validated['alamat']),
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()
            ->route('owner.cabang.index')
            ->with('success', 'Data cabang berhasil diperbarui.');
    }

    public function destroy(Cabang $cabang): RedirectResponse
    {
        if ($cabang->users()->exists() || $cabang->meja()->exists()) {
            return back()->withErrors([
                'cabang' => 'Cabang tidak bisa dihapus karena masih memiliki data staff atau meja. Nonaktifkan statusnya saja.',
            ]);
        }

        $cabang->delete();

        return redirect()
            ->route('owner.cabang.index')
            ->with('success', 'Cabang berhasil dihapus.');
    }
}