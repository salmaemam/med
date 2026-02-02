<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Slider extends Model  implements HasMedia
{
    use HasFactory, ModelTrait, InteractsWithMedia;

    protected $guarded = [];
    protected $appends = ["file", 'type'];
    protected $hidden = ["media"];

    # Relations

    protected function file(): Attribute
    {
        return Attribute::make(
            get: fn() =>
            $this->getFirstMediaUrl('slider_media')

        );
    }

     protected function type(): Attribute
    {
        return Attribute::make(
            get: function () {
                $media = $this->getFirstMedia('slider_media');

                if (! $media) {
                    return null;
                }

                return match (true) {
                    str_starts_with($media->mime_type, 'image/') => 'image',
                    str_starts_with($media->mime_type, 'video/') => 'video',
                    default => 'file',
                };
            }
        );
    }
}
