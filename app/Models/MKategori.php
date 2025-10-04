<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MKategori extends Model
{
    use HasFactory; 

    protected $table = 'kategoris'; // Nama tabel
    protected $primaryKey = 'id_kategori'; // Primary key
    public $timestamps = false; // Non-timestamps

    protected $fillable = [
        'nama_kategori', 'status'
    ];

    protected $casts = [
        'status' => 'string', // Enum field
    ];
    // public function kategoriFunction()
    // {
    //     return $this->hasMany(MBuku::class);
    // }
    public function bukus()
    {
        // return $this->hasMany(MBuku::class, 'id_kategori', 'id_kategori');
        return $this->hasMany(MBuku::class, 'id_kategori', 'id_kategori');
    }
}
