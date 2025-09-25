<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    use HasFactory;

    protected $table = 'kecamatan';
    protected $primaryKey = 'kode_wilayah';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_wilayah',
        'nama_kecamatan',
        'nama_kabupaten_kota',
    ];
}
