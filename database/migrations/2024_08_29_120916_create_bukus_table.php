<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBukusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id('id_buku'); // Primary key
            $table->string('judul_buku'); // Kolom judul buku
            $table->string('penulis')->nullable(); // Kolom penulis buku
            $table->year('tahun_terbit')->nullable(); // Kolom tahun terbit
            $table->integer('jumlah_buku'); // Kolom jumlah buku
            $table->string('gambar')->nullable(); // Kolom gambar buku
            $table->unsignedBigInteger('id_kategori'); // Kolom untuk relasi dengan tabel kategoris
            $table->enum('status', ['tersedia', 'dipinjam'])->default('tersedia'); // Kolom status buku
            $table->foreign('id_kategori')->references('id_kategori')->on('kategoris'); // Relasi dengan tabel kategoris
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bukus');
    }
}
