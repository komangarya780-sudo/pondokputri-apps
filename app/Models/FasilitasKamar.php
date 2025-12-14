<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FasilitasKamar extends Model
{
    use HasFactory;

    protected $table = 'fasilitas_kamars';

    protected $fillable = [
        'nama_fasilitas',
    ];

    public function spekKamars()
    {
        return $this->hasMany(SpekKamar::class);
    }

    // Relasi many-to-many ke tipe kamar
    public function tipeKamars()
    {
        return $this->belongsToMany(TipeKamar::class, 'spek_kamars', 'fasilitas_kamar_id', 'tipe_kamar_id');
    }

    protected static function booted()
    {
        static::created(function (FasilitasKamar $fasilitas) {
            // Pastikan setiap fasilitas baru otomatis terpasang ke tipe "Standard"
            $standard = TipeKamar::firstOrCreate(
                ['nama_tipe' => 'Standard'],
                ['kode_tipe' => 'STD', 'deskripsi' => 'Kamar standar dengan fasilitas dasar dan kenyamanan memadai.']
            );

            // Tambah tanpa menduplikasi pivot
            $standard->fasilitasKamars()->syncWithoutDetaching([$fasilitas->id]);
        });
    }
}
