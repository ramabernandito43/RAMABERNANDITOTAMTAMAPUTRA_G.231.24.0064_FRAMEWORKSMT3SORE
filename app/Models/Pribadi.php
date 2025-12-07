<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pribadi extends Model
{
    use HasFactory;

    protected $table = 'pribadis';              // Nama tabel di database
    protected $primaryKey = 'id_pribadi';       // Primary key bukan 'id'
    public $incrementing = true;                // Primary key auto increment
    protected $keyType = 'int';                 // Tipe integer

    public $timestamps = false;                 // Jika tabel tidak punya created_at & updated_at

    protected $fillable = [
        'nik',
        'nama_mahasiswa',
        'tempat_lahir',
        'tanggal_lahir',
    ];
}

