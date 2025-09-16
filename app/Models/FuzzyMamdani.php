<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuzzyMamdani extends Model
{
    protected $table = 'fuzzy_mamdani';
    protected $primaryKey = 'id_fuzzy';
    public $timestamps = false;
    protected $fillable =[
        'id_fuzzy',
        'id_sosial_ekonomi',
        'nilai_penghasilan',
        'nilai_tanggungan',
        'nilai_tempat_tinggal',
        'nilai_aset',
        'nilai_prioritas',
        'hasil_fuzzy',
        'status',
        'tgl_proses',
    ];

    public function sosial_ekonomi() {
        return $this->belongsTo(SosialEkonomi::class, 'id_sosial_ekonomi', 'id_sosial_ekonomi');
    }
    
}
