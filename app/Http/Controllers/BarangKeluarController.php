<?php

namespace App\Http\Controllers;

use App\Models\Barang_keluar;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangkeluar = Barang_keluar::all();
        return view('barangkeluar.index', compact('barangkeluar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barang = Barang::all(); 
        return view('barangkeluar.create', compact('barang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $barangkeluar = new Barang_keluar;
            $barangkeluar->id_barang = $request->id_barang;
            $barangkeluar->merk = $request->merk;
            $barangkeluar->jumlah = $request->jumlah;
            $barangkeluar->keterangan = $request->keterangan;
            $barangkeluar->tanggal_keluar_barang = $request->tanggal_keluar_barang;
            $barangkeluar->save();
    
            $barang = Barang::findOrFail($request->id_barang);
            $barang->stok -= $request->jumlah;
            $barang->save();

            session()->flash('success', 'Data Berhasil Ditambahkan'); 
            return redirect()->route('barangkeluar.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $barangkeluar = Barang_keluar::findOrFail($id);
        return view('barangkeluar.show', compact('barangkeluar'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barangkeluar = Barang_keluar::findOrFail($id);
        $barang = Barang::all();
        return view('barangkeluar.edit', compact('barangkeluar', 'barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $barangkeluar = Barang_keluar::findOrFail($id);

    // 1. Kembalikan stok barang lama (sebelum diedit)
    $barangLama = Barang::findOrFail($barangkeluar->id_barang);
    $barangLama->stok += $barangkeluar->jumlah;
    $barangLama->save();

    // 2. Update data di tabel barang_keluar
    $barangkeluar->id_barang = $request->id_barang;
    $barangkeluar->merk = $request->merk;
    $barangkeluar->jumlah = $request->jumlah;
    $barangkeluar->keterangan = $request->keterangan;
    $barangkeluar->tanggal_keluar_barang = $request->tanggal_keluar_barang;
    $barangkeluar->save();

    // 3. Tambah stok ke barang yang baru (menggunakan id_barang dan jumlah yang baru diinput)
    $barangBaru = Barang::findOrFail($request->id_barang);
    $barangBaru->stok -= $request->jumlah;
    $barangBaru->save();

    session()->flash('success', 'Data Berhasil Diedit');
    return redirect()->route('barangkeluar.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barangkeluar = Barang_keluar::findOrFail($id);

    // Ambil barang terkait
    $barang = Barang::findOrFail($barangkeluar->id_barang);
    
    // Kurangi stok karena data keluar dibatalkan/dihapus
    $barang->stok -= $barangkeluar->jumlah;
    $barang->save();

    // Hapus data transaksi
    $barangkeluar->delete();

    session()->flash('success', 'Data Berhasil Dihapus');
    return redirect()->route('barangkeluar.index');
    }
}
