<?php

namespace App\Http\Controllers\MasterAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;

class MasterAdminController extends Controller
{
    public function showLoginForm()
    {
        if (request()->cookie('is_login')) {
            $role = request()->cookie('role');

            return ($role == 'SUPER ADMIN') 
                ? redirect('/master-admin/dashboardMaster') 
                : redirect('/admin/dashboardAdmin');
        }

        return view('auth.login');
    }

    public function Login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = DB::table('user')
            ->join('role', 'user.idrole', '=', 'role.idrole')
            ->where('username', $request->username)
            ->select('user.*', 'role.nama_role')
            ->first();

        if (!$user) {
            return back()->withErrors(['username' => 'Username tidak ditemukan']);
        }

        if ($request->password == $user->password) {
            
            Cookie::queue('is_login', true);
            Cookie::queue('username', $user->username);
            Cookie::queue('role', $user->nama_role);

            if ($user->nama_role == 'SUPER ADMIN') {
                return redirect('/master-admin/dashboardMaster');
            } else {
                return redirect('/admin/dashboardAdmin');
            }
        }
        return back()->withErrors(['password' => 'Password Salah']);
    }

    public function logout()
    {
        Cookie::queue(Cookie::forget('is_login'));
        Cookie::queue(Cookie::forget('username'));
        Cookie::queue(Cookie::forget('role'));
        
        return redirect('/login');
    }
}
