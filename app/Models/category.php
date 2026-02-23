<?php

namespace App\Models;

use App\Models\Stationary;
use Illuminate\Database\Eloquent\Model;

class category extends Model
{
        protected $fillable = ['name',];

   function stationary()
    {
        return $this->hasMany(Stationary::class);
}
}
