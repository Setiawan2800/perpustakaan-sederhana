<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MBuku extends Model
{
    use HasFactory;
    protected $table = 'bukus'; // Nama tabel
    protected $primaryKey = 'id_buku'; // Primary key
    public $timestamps = false;

    // Nama tabel jika berbeda dari konvensi default
    // protected $table = 'bukus';

    // Kolom yang dapat diisi secara massal
    protected $fillable = [
        'judul_buku',
        'penulis',
        'tahun_terbit',
        'jumlah_buku',
        'gambar',
        'id_kategori',
        'status',
    ];

    // Relasi ke model kategori
    public function kategori()
    {
        return $this->belongsTo(MKategori::class, 'id_kategori', 'id_kategori');
    }
}
