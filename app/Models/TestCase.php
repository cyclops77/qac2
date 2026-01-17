<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestCase extends Model
{
    protected $guarded = [];

    public function testType()
    {
        return $this->belongsToMany(TestType::class,'test_case_types');
    }
    public function bugAttachments()
    {
        return $this->hasMany(BugAttachment::class, 'test_case_id','id');
    }
    public function featureAction()
    {
        return $this->belongsTo(FeatureAction::class);
    }
}
