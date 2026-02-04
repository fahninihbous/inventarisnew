<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datapeminjaman = Peminjaman::all();
        return view('peminjaman.index', compact('datapeminjaman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barang = Barang::all(); 
        return view('peminjaman.create', compact('barang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $datapeminjaman = new Peminjaman;
            $datapeminjaman->id_barang = $request->id_barang;
            $datapeminjaman->nama_peminjaman = $request->nama_peminjaman;
            $datapeminjaman->jumlah_barang_dipinjam  = $request->jumlah_barang_dipinjam ;
            $datapeminjaman->keterangan = $request->keterangan;
            $datapeminjaman->tanggal_peminjaman = $request->tanggal_peminjaman;
            $datapeminjaman->save();

            $barang = Barang::findOrFail($request->id_barang);
            $barang->stok -= $request->jumlah_barang_dipinjam ;
            $barang->save();

            session()->flash('success', 'Data Berhasil Ditambahkan'); 
            return redirect()->route('peminjaman.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $datapeminjaman = Peminjaman::findOrFail($id);
        return view('peminjaman.show', compact('datapeminjaman'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $datapeminjaman = Peminjaman::findOrFail($id);
        $barang = Barang::all();
        return view('peminjaman.edit', compact('datapeminjaman', 'barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $datapeminjaman = Peminjaman::findOrFail($id);

        $barangLama = Barang::findOrFail($datapeminjaman->id_barang);
        $barangLama->stok += $datapeminjaman->jumlah_barang_dipinjam ;
        $barangLama->save();

        $datapeminjaman->id_barang = $request->id_barang;
        $datapeminjaman->nama_peminjaman = $request->nama_peminjaman;
        $datapeminjaman->jumlah_barang_dipinjam  = $request->jumlah_barang_dipinjam ;
        $datapeminjaman->keterangan = $request->keterangan;
        $datapeminjaman->tanggal_peminjaman = $request->tanggal_peminjaman;
        $datapeminjaman->save();

        $barangBaru = Barang::findOrFail($request->id_barang);
        $barangBaru->stok -= $request->jumlah_barang_dipinjam ;
        $barangBaru->save();

        session()->flash('success', 'Data Berhasil Diedit');
        return redirect()->route('peminjaman.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $datapeminjaman = Peminjaman::findOrFail($id);

        $barang = Barang::findOrFail($datapeminjaman->id_barang);
        $barang->stok += $datapeminjaman->jumlah_barang_dipinjam ;
        $barang->save();

        $datapeminjaman->delete();

        session()->flash('success', 'Data Berhasil Dihapus');
        return redirect()->route('peminjaman.index');
    }
}