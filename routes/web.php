<?php

// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController;

// Route untuk menampilkan daftar inventaris
Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');

// Route untuk menyimpan barang baru (Metode POST)
Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');