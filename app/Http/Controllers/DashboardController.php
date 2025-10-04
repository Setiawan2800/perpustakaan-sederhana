<?php
namespace App\Http\Controllers;

// use App\Models\Anggota;
use App\Models\UserModel;
use App\Models\MKategori;
use App\Models\MBuku;
// use App\Models\Pinjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // // $anggotaCount = Anggota::count();
        // $kategoriCount = MKategori::count();
        // $bukuCount = MBuku::count();
        // // $pinjamanCount = Pinjaman::count();

        // return view('admin.dashboard', compact('kategoriCount', 'bukuCount', ));
        $anggotaCount = UserModel::count();
        $kategoriCount = MKategori::count();
        $bukuCount = MBuku::count();
        // $pinjamanCount = Pinjaman::count(); // Uncomment jika Anda menggunakan model ini

        return view('admin.dashboard', compact('anggotaCount','kategoriCount', 'bukuCount'));
        
    }
}
