<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $guarded = [];
    
    public function module()
    {
        return $this->belongsTo(Module::class, 'module_id');
    }
    public function featureActions()
    {
        return $this->hasMany(FeatureAction::class);
    }
}
