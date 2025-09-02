<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\dataBarang;
use App\Models\kategori;
use Illuminate\Support\Facades\Storage;

class Postcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.dashboard',['data'=>dataBarang::all()]);
    }

    public function indexi()
    {
        return view('dashboard.post',['data'=>dataBarang::all()]);
    }

    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.tambah',['kategori'=>kategori::all()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([ //validate data
            'nama_barang'=>'required',
            'kategori_id'=>'required',
            'stock'=>'required',
            'produksi_barang'=>'required',
            'gambar_barang'=>'image|file',
            'tanggal_masuk'=>'required'
        ]);

        if($request->file('gambar_barang')) {
            $validatedData['gambar_barang'] = $request->file('gambar_barang')->store('gambar-barang');
        }

        dataBarang::create($validatedData);

        return redirect('/dashboard');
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
    public function edit($id)
    {
        // Ambil data post berdasarkan ID
        $barang = dataBarang::findOrFail($id);

        // Ambil semua kategori
        $kategori = kategori::all();

        // Tampilkan halaman form edit dengan data post
        return view('dashboard.edit', compact('barang', 'kategori'));
    }

    public function update(Request $request, string $id)
    {
            $barang = dataBarang::findOrFail($id);

            // Validasi data yang diterima dari form
            $request->validate([
                'nama_barang' => 'required',
                'stock' => 'required|numeric',
                'produksi_barang' => 'required',
                'gambar_barang'=> $request->hasFile('gambar_barang') ? 'image|mimes:jpeg,png,jpg|max:10000' : '',
                'tanggal_masuk' => 'required|date',
                'kategori_id' => 'required|exists:kategoris,id',
            ]);

                $barang->nama_barang = $request->nama_barang;
                $barang->stock = $request->stock;
                $barang->produksi_barang = $request->produksi_barang;
                if($request->hasFile('gambar_barang')){
                    if($barang->gambar_barang){
                        Storage::delete($barang->gambar_barang);
                    }
                    $imagePath = $request->file('gambar_barang')->store('gambar-barang', 'public');
                    $barang->gambar_barang = $imagePath;
                }
                $barang->tanggal_masuk = $request->tanggal_masuk;
                $barang->kategori_id = $request->kategori_id;

                $barang->save();

                return redirect('/post')->with('Data Berhasil Diperbarui');
    }

    /**
     * Update the specified resource in storage.
     */
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        {
            $barang = dataBarang::findOrFail($id); // Temukan obat berdasarkan ID
            $barang->delete(); // Hapus obat dari database
        
            return redirect('/post')->with('success', 'Item has been deleted!');
        }
    }

}