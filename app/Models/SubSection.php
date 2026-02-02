<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubSection extends Model
{
    use HasFactory, ModelTrait;
    use HasTranslations;
    
    protected $guarded = []; 

    protected $translatable = ['title'];

    protected $casts = [
        'title' => 'array'
    ];
    # Relations
}
