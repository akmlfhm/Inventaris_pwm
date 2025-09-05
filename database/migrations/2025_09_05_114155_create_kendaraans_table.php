<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kendaraans', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_barang'); // contoh: Mobil, Sepeda Motor
            $table->string('nama_barang');  // contoh: Colt L 300
            $table->string('merk')->nullable();
            $table->integer('cc')->nullable();
            $table->string('warna')->nullable();
            $table->string('type')->nullable();
            $table->string('hak')->nullable(); // Milik, Sewa, dll
            $table->date('tgl_pembelian')->nullable();
            $table->string('penggunaan')->nullable();
            $table->string('asal_usul')->nullable();
            $table->bigInteger('harga')->nullable();
            $table->string('no_pol')->nullable()->unique();
            $table->string('keterangan')->nullable(); // contoh: Sudah dihapus
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraans');
    }
};
