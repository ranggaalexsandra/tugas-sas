<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use App\Models\Product; // Jika menggunakan Model

class InventoryController extends Controller
{
    // ... (method index() yang sudah ada) ...

    public function index()
    {
        // Data simulasi (tetap)
        $products = [
            ['code' => 'K001', 'name' => 'Laptop Gaming Aorus', 'price' => 18500000],
            ['code' => 'K002', 'name' => 'Monitor LED 24 inch', 'price' => 2500000],
            ['code' => 'K003', 'name' => 'Keyboard Mekanikal RGB', 'price' => 1200000],
            ['code' => 'K004', 'name' => 'Mouse Wireless Logitech', 'price' => 450000],
            ['code' => 'K005', 'name' => 'SSD NVMe 1TB', 'price' => 1800000],
        ];

        return view('inventory', compact('products'));
    }

    // Method baru untuk menyimpan data barang baru
    public function store(Request $request)
    {
        // Validasi data (Penting di Laravel)
        $request->validate([
            'code' => 'required|string|max:10',
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
        ]);

        // --- Simulasi Penyimpanan ke Database ---
        // $product = Product::create($request->all());

        // Untuk demo, kita kembalikan ke halaman sebelumnya dengan pesan sukses
        return redirect()->route('inventory.index')->with('success', 'Barang "' . $request->name . '" berhasil ditambahkan!');
    }
}
