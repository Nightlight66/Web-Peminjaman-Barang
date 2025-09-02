<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pinjam;
use App\Models\dataBarang;

class PinjamController extends Controller
{

    public function pinjam(){
        return view('peminjaman.datapinjam', ['pinjam'=>pinjam::all()]);
    }

    public function index()
    {
        $show = dataBarang::all();
        return view('user.userdash', compact('show'));
    }

    public function userpinjam($id)
    {
        // Ambil data post berdasarkan ID
        $userpinjam = dataBarang::findOrFail($id);

        // Tampilkan halaman form edit dengan data post
        return view('user.userpinjam', compact('userpinjam'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([ //validate data
            'nama_barang'=>'required',
            'nama_peminjam'=>'required',
            'tanggal_pinjam'=>'required',
            'tanggal_kembali'=>'required'
        ]);

        pinjam::create($validatedData);

        return redirect('/userdash');
    }

    public function edit($id)
    {
        // Ambil data post berdasarkan ID
        $pinjam = pinjam::findOrFail($id);

        // Tampilkan halaman form edit dengan data post
        return view('peminjaman.editpinjam', compact('pinjam'));
    }

    public function update(Request $request, string $id)
    {
            $pinjam = pinjam::findOrFail($id);

            // Validasi data yang diterima dari form
            $request->validate([
                'nama_barang' => 'required',
                'nama_peminjam' => 'required',
                'tanggal_pinjam' => 'required|date',
                'tanggal_kembali' => 'required|date',
            ]);

                $pinjam->nama_barang = $request->nama_barang;
                $pinjam->nama_peminjam = $request->nama_peminjam;
                $pinjam->tanggal_pinjam = $request->tanggal_pinjam;
                $pinjam->tanggal_kembali = $request->tanggal_kembali;

                $pinjam->save();

                return redirect('/datapinjam')->with('Data Berhasil Diperbarui');
    }

    public function destroyy(string $id)
    {
        {
            $pinjam = pinjam::findOrFail($id); // Temukan obat berdasarkan ID
            $pinjam->delete(); // Hapus obat dari database
        
            return redirect('/datapinjam')->with('success', 'Item has been deleted!');
        }
    }
}
