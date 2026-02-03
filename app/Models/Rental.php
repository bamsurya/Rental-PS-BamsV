<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'playstation_id',
        'nama_penyewa',
        'tanggal_sewa',
        'tanggal_kembali',
        'lama_sewa',
        'total_harga',
        'status'
    ];

    protected $casts = [
        'tanggal_sewa' => 'datetime',
        'tanggal_kembali' => 'datetime',
    ];

    public function playstation()
    {
        return $this->belongsTo(Playstation::class);
    }
    public function items()
{
    return $this->hasMany(RentalItem::class);
}

}
