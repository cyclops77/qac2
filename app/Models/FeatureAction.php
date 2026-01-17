<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatureAction extends Model
{
    protected $guarded = [];

    public function feature()
    {
        return $this->belongsTo(Feature::class);
    }
    public function testCases()
    {
        return $this->hasMany(TestCase::class, 'feature_action_id','id');
    }
}
