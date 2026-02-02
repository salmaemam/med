<?php

namespace App\Models;

use App\Models\SubSection;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Section extends Model implements HasMedia
{
    use HasFactory, ModelTrait;
    use HasTranslations , InteractsWithMedia;

    protected $guarded = [];

    protected $translatable = ['title'];

    protected $appends = ["subs_count"];

    protected $casts = [
        'title' => 'array'
    ];
    # Relations

    public function subs(): HasMany
    {
        return $this->hasMany(SubSection::class);
    }


    # Attributes

    public function subsCount(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->subs->count()
        );
    }
}
