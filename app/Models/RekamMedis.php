<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    protected $table = 'rekam_medis';
    protected $primaryKey = 'idrekam_medis';
    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;
    
    protected $fillable = [
        'anamnesa',
        'temuan_klinis',
        'diagnosa',
        'dokter_pemeriksa',
        'idreservasi_dokter'
    ];
    
    // Relasi ke ReservasiDokter
    public function reservasiDokter()
    {
        return $this->belongsTo(ReservasiDokter::class, 'idreservasi_dokter', 'idreservasi_dokter');
    }
    
    // Relasi ke RoleUser (Dokter)
    public function dokterPemeriksa()
    {
        return $this->belongsTo(RoleUser::class, 'dokter_pemeriksa', 'idrole_user');
    }
    
    // Relasi ke Pet melalui ReservasiDokter
    public function pet()
    {
        return $this->hasOneThrough(
            Pet::class,
            ReservasiDokter::class,
            'idreservasi_dokter', // Foreign key di temu_dokter
            'idpet', // Foreign key di pet
            'idreservasi_dokter', // Local key di rekam_medis
            'idpet' // Local key di temu_dokter
        );
    }
}
