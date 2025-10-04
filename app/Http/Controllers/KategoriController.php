<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MKategori;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $kategoris = MKategori::all();
        // // dd($kategoris); // Debugging
        // return view('admin.kategoris.index', compact('kategoris'));
        $kategoris = MKategori::orderBy('id_kategori', 'asc')->get();
        return view('admin.kategoris.index')->with('kategoris',$kategoris);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.kategoris.create'); 
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // $validated = $request->validate([
        //     'nama' => 'required',
        //     'status' => 'required',
        // ]);

        // $kategoris = new Mkategori;
        // #$kat->kat_id = 1829;
        // $kategoris->nama_kategori = $request->nama;
        // $kategoris->status = $request->status;
        // $kategoris->save();
        // return redirect('kategoris')->with('status', 'Sukses disimpan!');
        $validated = $request->validate([
            'nama' => 'required',
            'status' => 'required',
        ]);
    
        $kategoris = new MKategori;
        $kategoris->nama_kategori = $request->nama;
        $kategoris->status = $request->status;
        $kategoris->save();
    
        // Mengirim pesan sukses
        // return redirect('kategoris')->with('status', 'Kategori berhasil disimpan!');
        return redirect()->route('kategoris.index')->with('status', 'Kategori berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */ 
    public function edit($id)
    {
        $kategoris = MKategori::find($id);
        return view('admin.kategoris.edit', ['kategori'=>$kategoris]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // $kategoris = MKategori::where('id_kategori', $id)->first();
        // $kategoris->nama_kategori = $request->nama;
        // $kategoris->status = $request->status;
        // $kategoris->save();

        // return redirect('kategoris')->with('status', 'Sukses diupdate!');
        // Ambil data kategori berdasarkan id
        $kategoris = MKategori::where('id_kategori', $id)->first();

        // Pastikan nama input sesuai dengan yang diambil dari form
        $kategoris->nama_kategori = $request->input('nama_kategori'); // Mengambil data dari input 'nama_kategori'
        $kategoris->status = $request->input('status'); // Mengambil data dari input 'status'

        // Simpan perubahan ke database
        $kategoris->save();

        // Redirect kembali ke halaman daftar kategori dengan pesan sukses
        return redirect()->route('kategoris.index')->with('status', 'Kategori berhasil diupdate!');
    }
 
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
{
    // Temukan kategori berdasarkan ID
    $kategori = MKategori::findOrFail($id);

    // Cek apakah kategori sedang digunakan oleh buku
    $booksUsingCategory = $kategori->bukus()->count(); // Pastikan relasi 'bukus' sudah benar di model

    if ($booksUsingCategory > 0) {
        // Jika kategori sedang digunakan, kembalikan dengan pesan error
        return redirect()->route('kategoris.index')->withErrors(['Kategori sedang digunakan, tidak bisa dihapus.']);
    }

    // Lanjutkan dengan penghapusan jika kategori tidak digunakan
    $kategori->delete();

    // Kirim pesan sukses
    return redirect()->route('kategoris.index')->with('status', 'Kategori berhasil dihapus.');
}


}