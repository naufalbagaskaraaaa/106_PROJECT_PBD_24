<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; // Pastikan ini ada
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    // 1. Tampilkan Halaman Login
    public function showLoginForm()
    {
        // Cek apakah user masih punya cookie login yang valid
        if (request()->cookie('is_login')) {
            $role = request()->cookie('role');
            
            // Redirect sesuai role yang tersimpan
            if ($role == 'SUPER ADMIN') {
                return redirect('/master-admin/dashboardMaster');
            } else {
                return redirect('/admin/dashboardAdmin');
            }
        }

        // Pastikan kamu sudah buat file: resources/views/auth/login.blade.php
        return view('auth.login');
    }

    // 2. Proses Login
    public function login(Request $request)
    {
        // Validasi input agar tidak kosong
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Cari user di database menggunakan Query Builder
        // Kita sesuaikan nama kolom dengan Dump SQL terakhir kamu
        $user = DB::table('user')
            ->join('role', 'user.idRole', '=', 'role.idRole') // Perhatikan besar kecil huruf
            ->where('username', $request->username)
            ->select('user.*', 'role.nama_role')
            ->first();

        // Cek 1: Apakah user ditemukan?
        if (!$user) {
            return back()->withErrors(['username' => 'Username tidak ditemukan.']);
        }

        // Cek 2: Apakah statusnya Aktif ('1')?
        // Di dump kamu status pakai string '1' atau 'aktif'? 
        // Kalau view master pakai IF(status=1,'aktif',..), berarti di tabel aslinya angka 1.
        if ($user->status != 1 && $user->status != '1') {
            return back()->withErrors(['username' => 'Akun ini sedang non-aktif.']);
        }

        // Cek 3: Password (Plain Text sesuai request)
        if ($request->password == $user->password) {
            
            // --- LOGIN BERHASIL: SIMPAN COOKIE ---
            
            // Simpan selama 60 menit
            Cookie::queue('is_login', true, 60);
            Cookie::queue('username', $user->username, 60);
            Cookie::queue('role', $user->nama_role, 60);
            
            // Redirect sesuai Role
            if ($user->nama_role == 'SUPER ADMIN') {
                return redirect('/master-admin/dashboardMaster');
            } else {
                return redirect('/admin/dashboardAdmin'); // Untuk ADMIN biasa
            }
        }

        // Jika password salah
        return back()->withErrors(['password' => 'Password salah.']);
    }

    // 3. Proses Logout
    public function logout()
    {
        // Hapus semua cookie
        Cookie::queue(Cookie::forget('is_login'));
        Cookie::queue(Cookie::forget('username'));
        Cookie::queue(Cookie::forget('role'));
        
        return redirect('/login');
    }
}