<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserDetails extends Model
{
    use SoftDeletes;
    
    protected $table = "user_details";

    protected $hidden = [
        'created_at' ,
        "updated_at" ,
    ];

    protected $guarded = [];

    public function scopeReview(Builder $q)
    {
        return $q->where("status" , "review");
    }
}
