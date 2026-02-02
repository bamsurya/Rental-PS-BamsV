<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalItem extends Model
{
    protected $fillable = [
        'rental_id',
        'playstation_id',
        'qty',
        'harga',
        'subtotal'
    ];
}
