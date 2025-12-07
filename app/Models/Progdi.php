<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progdi extends Model
{
    use HasFactory;

    protected $table = 'progdis';      // nama tabel
    protected $primaryKey = 'id_progdi'; // primary key yang benar
    public $incrementing = true;       // auto increment
    protected $keyType = 'int';        // tipe integer

    protected $fillable = [
        'nm_fakultas',
        'nm_progdi'
    ];
}
