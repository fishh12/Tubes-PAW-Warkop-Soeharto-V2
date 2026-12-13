<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriMenuController extends Controller
{
    public function index(): View
    {
        $kategoriList = KategoriMenu::withCount('menu')
            ->orderBy('urutan')
            ->orderBy('nama_kategori')
            ->get();

        return view('owner.kategori.index', compact('kategoriList'));
    }

    public function create(): View
    {
        $nextUrutan = ((int) KategoriMenu::max('urutan')) + 1;
        $kategori = new KategoriMenu(['urutan' => $nextUrutan]);

        return view('owner.kategori.form', compact('kategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50', 'unique:kategori_menu,nama_kategori'],
            'urutan' => ['required', 'integer', 'min:1', 'max:999'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Kategori tersebut sudah terdaftar.',
            'urutan.required' => 'Urutan tampil wajib diisi.',
        ]);

        KategoriMenu::create([
            'nama_kategori' => trim($validated['nama_kategori']),
            'urutan' => $validated['urutan'],
        ]);

        return redirect()
            ->route('owner.kategori.index')
            ->with('success', 'Kategori menu berhasil ditambahkan.');
    }

    public function edit(KategoriMenu $kategori): View
    {
        return view('owner.kategori.form', compact('kategori'));
    }

    public function update(Request $request, KategoriMenu $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kategori_menu', 'nama_kategori')->ignore($kategori->id),
            ],
            'urutan' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $kategori->update([
            'nama_kategori' => trim($validated['nama_kategori']),
            'urutan' => $validated['urutan'],
        ]);

        return redirect()
            ->route('owner.kategori.index')
            ->with('success', 'Kategori menu berhasil diperbarui.');
    }

    public function destroy(KategoriMenu $kategori): RedirectResponse
    {
        if ($kategori->menu()->exists()) {
            return back()->withErrors([
                'kategori' => 'Kategori tidak bisa dihapus karena masih digunakan oleh daftar menu.',
            ]);
        }

        $kategori->delete();

        return redirect()
            ->route('owner.kategori.index')
            ->with('success', 'Kategori menu berhasil dihapus.');
    }
}