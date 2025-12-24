<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = [
        'user_id',
        'skin_name',
        'cost',
        'price',
        'buy_date',
        'sell_date'
    ];
}
