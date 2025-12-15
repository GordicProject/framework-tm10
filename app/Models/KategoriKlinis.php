<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriKlinis extends Model
{
    protected $table = 'kategori_klinis';
    protected $primaryKey = 'idkategori_klinis';
    public $timestamps = false;
    public $incrementing = false;
    
    protected $fillable = [
        'idkategori_klinis',
        'nama_kategori_klinis'
    ];
}
