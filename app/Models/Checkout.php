<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checkout extends Model
{
    use HasFactory;

    protected $fillable = [
        'pelanggan_id',
        'total_amount',
        'bukti_path',
        'keterangan',
        'status',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function reservations()
    {
        return $this->belongsToMany(Reservasi::class, 'checkout_items')
            ->withPivot(['allocated_amount'])
            ->withTimestamps();
    }
}
