<?php

namespace App\Http\Controllers;

use App\Models\Barang_masuk;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangmasuk = Barang_masuk::all();
        return view('barangmasuk.index', compact('barangmasuk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barang = Barang::all(); 
        return view('barangmasuk.create', compact('barang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            // $request->validate([
            //     'id_barang' => 'required|exists:barangs,id',
            //     'merk'      => 'required|string|max:255',
            //     'jumlah'    => 'required|numeric|min:1',
            //     'tanggal_masuk_barang' => 'required|date',
            // ]);

            $barangmasuk = new Barang_masuk;
            $barangmasuk->id_barang = $request->id_barang;
            $barangmasuk->merk = $request->merk;
            $barangmasuk->jumlah = $request->jumlah;
            $barangmasuk->keterangan = $request->keterangan;
            $barangmasuk->tanggal_masuk_barang = $request->tanggal_masuk_barang;
            $barangmasuk->save();
    
            $barang = Barang::findOrFail($request->id_barang);
            $barang->stok += $request->jumlah;
            $barang->save();

            session()->flash('success', 'Data Berhasil Ditambahkan'); 
            return redirect()->route('barangmasuk.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $barangmasuk = Barang_masuk::findOrFail($id);
        return view('barangmasuk.show', compact('barangmasuk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barangmasuk = Barang_masuk::findOrFail($id);
        $barang = Barang::all();
        return view('barangmasuk.edit', compact('barangmasuk', 'barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $barangmasuk = Barang_masuk::findOrFail($id);

    // 1. Kembalikan stok barang lama (sebelum diedit)
    $barangLama = Barang::findOrFail($barangmasuk->id_barang);
    $barangLama->stok -= $barangmasuk->jumlah;
    $barangLama->save();

    // 2. Update data di tabel barang_masuk
    $barangmasuk->id_barang = $request->id_barang;
    $barangmasuk->merk = $request->merk;
    $barangmasuk->jumlah = $request->jumlah;
    $barangmasuk->keterangan = $request->keterangan;
    $barangmasuk->tanggal_masuk_barang = $request->tanggal_masuk_barang;
    $barangmasuk->save();

    // 3. Tambah stok ke barang yang baru (menggunakan id_barang dan jumlah yang baru diinput)
    $barangBaru = Barang::findOrFail($request->id_barang);
    $barangBaru->stok += $request->jumlah;
    $barangBaru->save();

    session()->flash('success', 'Data Berhasil Diedit');
    return redirect()->route('barangmasuk.index');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    $barangmasuk = Barang_masuk::findOrFail($id);

    // Ambil barang terkait
    $barang = Barang::findOrFail($barangmasuk->id_barang);
    
    // Kurangi stok karena data masuk dibatalkan/dihapus
    $barang->stok -= $barangmasuk->jumlah;
    $barang->save();

    // Hapus data transaksi
    $barangmasuk->delete();

    session()->flash('success', 'Data Berhasil Dihapus');
    return redirect()->route('barangmasuk.index');
}
    }
