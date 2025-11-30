<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\SiteController;
use App\Http\Controllers\Barang\BarangController;
use App\Http\Controllers\Barang\BarangAllController;
use App\Http\Controllers\Vendor\VendorController;
use App\Http\Controllers\Vendor\VendorAllController;
use App\Http\Controllers\Satuan\SatuanController;
use App\Http\Controllers\Satuan\SatuanAllController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\UserAllController;
use App\Http\Controllers\Margin\MarginController;
use App\Http\Controllers\Margin\MarginAllController;
use App\Http\Controllers\Transaksi\PengadaanController;
use App\Http\Controllers\Transaksi\PenerimaanController;
use App\Http\Controllers\Transaksi\KartuStokController;
use App\Http\Controllers\Transaksi\PenjualanController;

Route::get('/', [SiteController::class, 'index'])->name('site.dashboard');
Route::get('/dashboardMaster', [SiteController::class, 'index']); 


Route::get('/master-admin/barang', [BarangController::class, 'indexAktif'])->name('master-admin.barang');
Route::get('/master-admin/barang-all', [BarangAllController::class, 'indexAll'])->name('master-admin.barang-all');

Route::get('/master-admin/vendor', [VendorController::class, 'indexAktif'])->name('master-admin.vendor');
Route::get('/master-admin/vendor-all', [VendorAllController::class, 'indexAll'])->name('master-admin.vendor-all');

Route::get('/master-admin/satuan', [SatuanController::class, 'indexAktif'])->name('master-admin.satuan');
Route::get('/master-admin/satuan-all', [SatuanAllController::class, 'indexAll'])->name('master-admin.satuan-all');

Route::get('/master-admin/user', [UserController::class, 'indexAktif'])->name('master-admin.user');
Route::get('/master-admin/user-all', [UserAllController::class, 'indexAll'])->name('master-admin.user-all');

Route::get('/master-admin/margin', [MarginController::class, 'indexAktif'])->name('master-admin.margin');
Route::get('/master-admin/margin-all', [MarginAllController::class, 'indexAll'])->name('master-admin.margin-all');

Route::get('/transaksi/pengadaan', [PengadaanController::class, 'index'])->name('transaksi.pengadaan.index');
Route::get('/transaksi/pengadaan/create', [PengadaanController::class, 'create']);
Route::post('/transaksi/pengadaan/store', [PengadaanController::class, 'store']);
Route::get('/transaksi/pengadaan/show/{id}', [PengadaanController::class, 'show']);
Route::post('/transaksi/pengadaan/cancel/{id}', [PengadaanController::class, 'cancel']);


Route::get('/transaksi/penerimaan', [PenerimaanController::class, 'index'])
->name('transaksi.penerimaan.index');
Route::get('/transaksi/penerimaan/create', [PenerimaanController::class, 'create']);
Route::post('/transaksi/penerimaan/store', [PenerimaanController::class, 'store']);
Route::get('/transaksi/penerimaan/show/{id}', [PenerimaanController::class, 'show']);

Route::get('/transaksi/penjualan', [PenjualanController::class, 'index'])
->name('transaksi.penjualan.index');
Route::get('/transaksi/penjualan/create', [PenjualanController::class, 'create']);
Route::post('/transaksi/penjualan/store', [PenjualanController::class, 'store']);
Route::get('/transaksi/penjualan/show/{id}', [PenjualanController::class, 'show']);

Route::get('/transaksi/kartu_stok', [KartuStokController::class, 'index'])->name('transaksi.kartu_stok.index');
