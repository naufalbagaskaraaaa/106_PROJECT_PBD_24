<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiteController extends Controller
{
    public function index()
    {
        return view('site.dashboard');
    }

    public function cekKoneksi()
    {
        try {
            DB::connection()->getPdo();
            return 'db berhasil connect sayang';
        } catch (\Exception $e) {
            return 'koneksi ke db gagal haha : ' . $e->getMessage();
        }
    }
}
