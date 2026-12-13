<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Cabang;
use App\Models\KategoriMenu;
use App\Models\Meja;
use App\Models\Menu;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'cabang_aktif' => Cabang::where('aktif', true)->count(),
            'user_aktif' => User::where('aktif', true)->count(),
            'meja_aktif' => Meja::where('aktif', true)->count(),
            'kategori_total' => KategoriMenu::count(),
            'menu_tersedia' => Menu::where('aktif', true)->where('tersedia', true)->count(),
            'menu_habis' => Menu::where('aktif', true)->where('tersedia', false)->count(),
        ];

        $kategoriStats = KategoriMenu::withCount('menu')
            ->orderBy('urutan')
            ->get();

        $cabangList = Cabang::withCount(['meja', 'users'])
            ->orderBy('nama_cabang')
            ->get();

        $menuTerbaru = Menu::with('kategori')
            ->where('aktif', true)
            ->latest('id')
            ->take(4)
            ->get();

        return view('owner.dashboard', compact('stats', 'kategoriStats', 'cabangList', 'menuTerbaru'));
    }
}