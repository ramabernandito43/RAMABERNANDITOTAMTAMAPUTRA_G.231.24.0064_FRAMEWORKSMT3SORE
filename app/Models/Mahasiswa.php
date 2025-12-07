<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswas';      // nama tabel
    protected $primaryKey = 'id_mahasiswa'; // primary key yang benar

    public $timestamps = false; // kalau tidak memakai created_at & updated_at
}
