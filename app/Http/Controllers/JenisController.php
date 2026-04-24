<?php

namespace App\Http\Controllers;
use App\Models\jenis;
use Illuminate\Http\Request;

class JenisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function jjenis()
    {
        $jenis = \App\Models\jenis::all();
        return view('home.jenis.jjenis', compact('jenis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $nama_jenis = \App\Models\jenis::all();
        return view('home.jenis.create', compact('nama_jenis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        \App\Models\jenis::create($request->all());
        return redirect('/jenis')->with('success', 'Jenis barang berhasil ditambahkan.');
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
    public function edit(string $id_jenis)
    {
        //
            $item = \App\Models\jenis::find($id_jenis);
                    if (!$item) {
                            return redirect('/jenis')->with('error', 'Data tidak ditemukan!');
                        }
                        return view('home.jenis.edit', compact('item'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_jenis)
    {
        //
        $item = \App\Models\jenis::find($id_jenis);
        $data = $request->except(['_token', '_method']);
        $item->update($data);
        return redirect('/jenis')->with('success', 'Data berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_jenis)
    {
        //
        \App\Models\jenis::destroy($id_jenis);
        $jenis = \App\Models\jenis::find($id_jenis);
        if (!$jenis) {
            return redirect('/jenis')->with('success', 'Data berhasil dihapus.');
        }
        return redirect('/jenis')->with('error', 'Data tidak berhasil dihapus!');   
    }
}
