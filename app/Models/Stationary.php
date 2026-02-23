<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\category;
use App\Models\Order;

class Stationary extends Model
{
    /**
     * The table associated with the model.
     * Migration created the table as singular `stationary`, so set it explicitly.
     */
    // use plural table name to match Laravel conventions and foreign keys
    protected $table = 'stationaries';
    protected $fillable = [
        'name',
        'category_id',
        'description',
        'price',
        'stock_quantity',
    ];

    /**
     * Category this stationary item belongs to.
     */
    public function category()
    {
        return $this->belongsTo(category::class);
    }

    function orders()
    {
        return $this->hasMany(Order::class, 'stationary_id');
    }
}
