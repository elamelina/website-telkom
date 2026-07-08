<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KelolaAkunController extends Controller
{
    /**
     * Menampilkan halaman utama kelola akun dengan list user.
     */
    public function index()
    {
        // Mengambil seluruh rekaman user dari tabel di database
        $users = User::all();

        // Mengembalikan view 'kelola-akun.blade.php' dengan membawa data objek user
        return view('kelola-akun', compact('users'));
    }

    /**
     * TAMBAHAN: Menyimpan Akun Baru ke Database.
     */
    public function store(Request $request)
    {
        // Validasi inputan data form tambah akun
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'role'     => 'required|string|in:admin,staff',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'username.unique'    => 'Username sudah terdaftar di sistem.',
            'password.min'       => 'Password minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        // Menyimpan data terenkripsi ke database
        User::create([
            'username' => $request->username,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        // Kembali ke halaman kelola akun dengan membawa alert sukses
        return redirect()->back()->with('success', 'Akun baru berhasil ditambahkan!');
    }

    /**
     * Memperbarui password akun pengguna yang sudah ada.
     */
    public function update(Request $request)
    {
        // 1. Validasi inputan form modal (Password minimal 6 karakter sesuai mockup)
        $request->validate([
            'username'         => 'required|string',
            'current_password' => 'required',
            'password'         => 'required|string|min:6|confirmed', // 'confirmed' otomatis mengecek field password_confirmation
        ], [
            'password.min'       => 'Password baru minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.'
        ]);

        // 2. Tangkap data username dari <input type="hidden" name="username">
        $username = $request->input('username');

        // 3. Cari data user di database berdasarkan primary key (username)
        $user = User::where('username', $username)->first();

        if (!$user) {
            return redirect()->back()->withErrors(['error' => 'Data pengguna tidak ditemukan.']);
        }

        // 4. Verifikasi apakah password saat ini cocok dengan password di database
        if (!Hash::check($request->input('current_password'), $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Password saat ini yang Anda masukkan salah.']);
        }

        // 5. Update password baru (di-hash menggunakan bcrypt otomatis demi keamanan database)
        $user->password = Hash::make($request->input('password'));
        $user->save(); // Otomatis memperbarui kolom updated_at

        // 6. Kembali ke halaman dengan pesan sukses (Menggunakan back() agar lebih aman dan dinamis)
        return redirect()->back()->with('success', "Password untuk akun {$username} berhasil diperbarui.");
    }
}