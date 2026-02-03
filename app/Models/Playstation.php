<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Playstation extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_ps',
        'tipe',
        'harga_sewa',
        'stok',
        'gambar',
        'games',
    ];
    public function rentalItems()
{
    return $this->hasMany(RentalItem::class);
}

}
