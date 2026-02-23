<?php

namespace App\Models;

use App\Models\User;
use App\Models\Stationary;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'stationary_id',
        'qty',
        'total_price',
        'payment',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function product()
    {
        return $this->belongsTo(Stationary::class);
    }
    
}
