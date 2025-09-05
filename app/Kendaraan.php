<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;

    protected $table = 'kendaraans'; // pastikan sesuai nama tabel
    protected $fillable = [
        'jenis_barang',
        'nama_barang',
        'merk',
        'cc',
        'warna',
        'type',
        'hak',
        'tgl_pembelian',
        'penggunaan',
        'asal_usul',
        'harga',
        'no_pol',
        'keterangan',
    ];
}
