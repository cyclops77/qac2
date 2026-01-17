<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $guarded = [];

    public function features()
    {
        return $this->hasMany(Feature::class);
    }
}
