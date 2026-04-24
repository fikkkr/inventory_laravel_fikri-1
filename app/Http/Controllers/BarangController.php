<?php

namespace App\Http\Controllers;
use App\Models\barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function bbarang()
    {
        $barang = \App\Models\barang::with('jenis')->get();
        return view('home.barang.bbarang', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $nama_barang = \App\Models\barang::all();
        $id_jenis = \App\Models\jenis::all();
        $harga = \App\Models\barang::all();
        $stok = \App\Models\barang::all();
        return view('home.barang.create', compact('nama_barang', 'id_jenis',     'harga', 'stok'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        \App\Models\barang::create($request->all());
        return redirect('/barang')->with('success', 'Barang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
                $item = \App\Models\barang::find($id);
                $id_jenis = \App\Models\jenis::all();
                if (!$item) {
                        return redirect('/barang')->with('error', 'Data tidak ditemukan!');
                    }

                return view('home.barang.edit', compact('item', 'id_jenis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $item = \App\Models\barang::find($id);
        
        // Ambil data selain _token dan _method biar ga pusing men
        $data = $request->except(['_token', '_method']);
        
        $item->update($data);
        
        return redirect('/barang')->with('success', 'Barang berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        \App\Models\barang::destroy($id);
        $barang = \App\Models\barang::find($id);
        if (!$barang) {
            return redirect('/barang')->with('success', 'Barang berhasil dihapus.');
            }
            return redirect('/barang')->with('error', 'Data tidak berhasil dihapus!');
    }
}
