<?php

use Illuminate\Support\Facades\Route;
use App\Models\Kategori;
use App\Models\Meja;
use App\Livewire\PesanMeja;
use App\Livewire\PesananSaya;

Route::get('/', function () {
    $categories = Kategori::orderBy('urutan')->get();
    $tables = Meja::orderBy('nomor_meja')->get();
    
    // Fetch some popular products
    $popularProducts = App\Models\Produk::where('tersedia', true)
        ->take(4)
        ->get();
        
    return view('welcome', compact('categories', 'tables', 'popularProducts'));
})->name('home');

Route::redirect('/login', '/admin/login')->name('login');

Route::middleware(['auth'])->group(function () {
    Route::get('/pesan-meja', PesanMeja::class)->name('pesan-meja');
    Route::get('/pesanan-saya', PesananSaya::class)->name('pesanan-saya');
});
