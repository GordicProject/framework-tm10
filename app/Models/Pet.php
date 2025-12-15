<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $table = 'pet';
    protected $primaryKey = 'idpet';
    public $timestamps = false;
    
    protected $fillable = [
        'nama',
        'tanggal_lahir',
        'jenis_kelamin',
        'idpemilik',
        'idras_hewan'
    ];
    
    // Relasi ke Pemilik (Many to One)
    public function pemilik()
    {
        return $this->belongsTo(Pemilik::class, 'idpemilik', 'idpemilik');
    }
    
    // Relasi ke RasHewan (Many to One)
    public function rasHewan()
    {
        return $this->belongsTo(RasHewan::class, 'idras_hewan', 'idras_hewan');
    }
}
