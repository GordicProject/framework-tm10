<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemilik extends Model
{
    protected $table = 'pemilik';
    protected $primaryKey = 'idpemilik';
    public $timestamps = false;
    
    protected $fillable = [
        'nama',
        'alamat',
        'no_wa',
        'iduser'
    ];
    
    // Relasi ke User (Many to One)
    public function user()
    {
        return $this->belongsTo(User::class, 'iduser', 'iduser');
    }
    
    // Relasi ke Pet (One to Many)
    public function pets()
    {
        return $this->hasMany(Pet::class, 'idpemilik', 'idpemilik');
    }
}
