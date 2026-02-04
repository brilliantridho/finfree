<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use HasFactory;

class Simulation extends Model
{
     protected $fillable = [
        'item_type',
        'item_name',
        'price',
        'down_payment',
        'interest_rate',
        'interest_type',
        'tenor_months',
        'monthly_payment',
        'total_interest',
        'total_payment',
        'user_id', // jika kamu ingin menyimpan ID user juga
    ];
}
