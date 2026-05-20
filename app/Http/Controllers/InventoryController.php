<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;

class InventoryController extends Controller
{
    // READ: Menampilkan halaman inventory beserta data stok
    public function index()
    {
        // Mengambil semua data dari database, diurutkan dari yang terbaru
        $items = Inventory::orderBy('created_at', 'desc')->get();
        return view('inventory', compact('items'));
    }

    // CREATE: Menyimpan data barang baru ke database
    public function store(Request $request)
    {
        // Validasi inputan agar tidak ada data kosong atau salah format
        $request->validate([
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'stock_quantity' => 'required|integer|min:0',
            'unit_price' => 'required|numeric|min:0',
        ]);

        // Simpan ke database
        Inventory::create($request->all());

        return redirect()->back()->with('success', 'Barang baru berhasil ditambahkan ke dalam sistem!');
    }

    // DELETE: Menghapus data barang
    public function destroy($id)
    {
        $item = Inventory::findOrFail($id);
        $item->delete();

        return redirect()->back()->with('success', 'Data barang berhasil dihapus!');
    }
}