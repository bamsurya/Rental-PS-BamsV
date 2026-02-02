<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;
    
     protected $fillable = [
        'user_id',
        'nama',
        'no_hp',
        'alamat',
        'no_ktp',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
