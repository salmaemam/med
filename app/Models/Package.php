<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Package extends Model
{
    use HasFactory, ModelTrait , SoftDeletes;

    protected $guarded = [];

    protected $filters = ["activation" , "name"];

    # Relations

    public function announcements():HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    
}
