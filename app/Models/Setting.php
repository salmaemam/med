<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Contracts\Database\Eloquent\Builder;

class Setting extends Model implements HasMedia
{
    use ModelTrait;
    use InteractsWithMedia;

    protected $casts = [
        'value' => 'array',
    ];
    protected $guarded = [];

    protected $filters = ["key"];

    public function scopeOfKey(Builder $q , $key)
    {
        return $q->where('key' , $key);
    }

}
