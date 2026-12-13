<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Cabang;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $roleFilter = $request->query('role');

        $users = User::with('cabang')
            ->when(in_array($roleFilter, ['owner', 'kasir', 'dapur_barista'], true), function ($query) use ($roleFilter) {
                $query->where('role', $roleFilter);
            })
            ->orderBy('role')
            ->orderBy('nama')
            ->get();

        return view('owner.users.index', compact('users', 'roleFilter'));
    }

    public function create(): View
    {
        $user = new User(['role' => 'kasir', 'aktif' => true]);
        $cabangList = Cabang::orderBy('nama_cabang')->get();

        return view('owner.users.form', compact('user', 'cabangList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cabang_id' => ['nullable', 'exists:cabang,id'],
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', Rule::in(['owner', 'kasir', 'dapur_barista'])],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, strip, dan garis bawah.',
            'username.unique' => 'Username sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'cabang_id' => $validated['cabang_id'] ?? null,
            'nama' => trim($validated['nama']),
            'username' => trim($validated['username']),
            'password' => $validated['password'], // otomatis di-hash bcrypt oleh cast 'hashed'
            'role' => $validated['role'],
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()
            ->route('owner.users.index')
            ->with('success', 'Akun staff berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $cabangList = Cabang::orderBy('nama_cabang')->get();

        return view('owner.users.form', compact('user', 'cabangList'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'cabang_id' => ['nullable', 'exists:cabang,id'],
            'nama' => ['required', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'role' => ['required', Rule::in(['owner', 'kasir', 'dapur_barista'])],
        ], [
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $aktif = $request->boolean('aktif');

        if ($user->id === $request->user()->id && (! $aktif || $validated['role'] !== 'owner')) {
            return back()
                ->withInput()
                ->withErrors(['role' => 'Akun Anda sendiri tidak boleh dinonaktifkan atau diturunkan dari role owner.']);
        }

        $data = [
            'cabang_id' => $validated['cabang_id'] ?? null,
            'nama' => trim($validated['nama']),
            'username' => trim($validated['username']),
            'role' => $validated['role'],
            'aktif' => $aktif,
        ];

        if ($request->filled('password')) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);

        return redirect()
            ->route('owner.users.index')
            ->with('success', 'Akun staff berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Tidak dapat menghapus akun yang sedang digunakan.']);
        }

        try {
            $user->delete();
        } catch (QueryException) {
            return back()->withErrors([
                'user' => 'Akun ini masih terkait dengan riwayat transaksi. Nonaktifkan statusnya saja.',
            ]);
        }

        return redirect()
            ->route('owner.users.index')
            ->with('success', 'Akun staff berhasil dihapus.');
    }
}