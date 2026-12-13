<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $kategoriId = $request->query('kategori_id');
        $keyword = trim((string) $request->query('q'));

        $kategoriList = KategoriMenu::orderBy('urutan')->get();

        $menuList = Menu::with('kategori')
            ->when($kategoriId, fn ($q) => $q->where('kategori_id', $kategoriId))
            ->when($keyword !== '', fn ($q) => $q->where('nama_menu', 'like', "%{$keyword}%"))
            ->orderBy('kategori_id')
            ->orderBy('nama_menu')
            ->get();

        return view('owner.menu.index', compact('menuList', 'kategoriList', 'kategoriId', 'keyword'));
    }

    public function create(): View
    {
        $menu = new Menu(['tersedia' => true, 'aktif' => true]);
        $kategoriList = KategoriMenu::orderBy('urutan')->get();

        return view('owner.menu.form', compact('menu', 'kategoriList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori_menu,id'],
            'nama_menu' => ['required', 'string', 'max:100', 'unique:menu,nama_menu'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_menu.unique' => 'Nama menu sudah ada.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto yang didukung: JPG, JPEG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $fotoPath = $request->hasFile('foto')
            ? $request->file('foto')->store('menu', 'public')
            : null;

        Menu::create([
            'kategori_id' => $validated['kategori_id'],
            'nama_menu' => trim($validated['nama_menu']),
            'deskripsi' => isset($validated['deskripsi']) ? trim($validated['deskripsi']) : null,
            'harga' => $validated['harga'],
            'foto_path' => $fotoPath,
            'tersedia' => $request->boolean('tersedia'),
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()
            ->route('owner.menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        $kategoriList = KategoriMenu::orderBy('urutan')->get();

        return view('owner.menu.form', compact('menu', 'kategoriList'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori_menu,id'],
            'nama_menu' => [
                'required',
                'string',
                'max:100',
                Rule::unique('menu', 'nama_menu')->ignore($menu->id),
            ],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_menu.unique' => 'Nama menu sudah ada.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $fotoPath = $menu->foto_path;

        if ($request->boolean('hapus_foto') && $fotoPath) {
            Storage::disk('public')->delete($fotoPath);
            $fotoPath = null;
        }

        if ($request->hasFile('foto')) {
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('foto')->store('menu', 'public');
        }

        $menu->update([
            'kategori_id' => $validated['kategori_id'],
            'nama_menu' => trim($validated['nama_menu']),
            'deskripsi' => isset($validated['deskripsi']) ? trim($validated['deskripsi']) : null,
            'harga' => $validated['harga'],
            'foto_path' => $fotoPath,
            'tersedia' => $request->boolean('tersedia'),
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()
            ->route('owner.menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function toggleTersedia(Menu $menu): RedirectResponse
    {
        $menu->update(['tersedia' => ! $menu->tersedia]);

        $statusLabel = $menu->tersedia ? 'Tersedia' : 'Habis';

        return back()->with('success', "Status {$menu->nama_menu} diubah menjadi {$statusLabel}.");
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $fotoPath = $menu->foto_path;

        try {
            $menu->delete();
        } catch (QueryException) {
            return back()->withErrors([
                'menu' => 'Menu tidak bisa dihapus karena sudah ada dalam riwayat pesanan. Nonaktifkan statusnya saja.',
            ]);
        }

        if ($fotoPath) {
            Storage::disk('public')->delete($fotoPath);
        }

        return redirect()
            ->route('owner.menu.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}