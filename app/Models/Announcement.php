<?php

namespace App\Models;

use App\Traits\ModelTrait;
use App\Models\AnnouncementDate;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Announcement extends Model implements HasMedia
{
    use HasFactory, ModelTrait , InteractsWithMedia ;

    protected $guarded = [];

    protected $appends = ["images"];

    protected $hidden = ["media"];

    protected $filters = ["name" , "number" , "brand_name" , "date" , "city_id" , "status" , "payemnt_status"];

    #Scopes
    public function scopeOfName(Builder $q , $name)
    {
        return $q->where("name" , "LIKE" , "%$name%");
    }
    public function scopeOfNumber(Builder $q , $number)
    {
        return $q->where("id"  , $number);
    }

    public function scopeOfPayemnt_status(Builder $q , $payemnt_status)
    {
        return $q->where("payemnt_status"  , $payemnt_status);
    }

    public function scopeOfStatus(Builder $q , $status)
    {
        return $q->where("status" , $status);
    }
      public function scopeOfCity_id(Builder $q , $city_id)
    {
        return $q->where("city_id"  , $city_id);
    }

     public function scopeOfBrand_name(Builder $q , $name)
    {
        return $q->whereHas("store.providerDetails", function($q) use($name){
            return $q->where("brand_name" , "LIKE" , "%$name%");
        });
    }
    protected static function booted()
    {
        static::observe(\App\Observers\AnnouncementObserver::class);
    }
    public function scopeOfDate(Builder $q , $date)
    {
        return $q->whereHas("dates" , function($q) use($date)
        {
            return $q->whereDate("start_at" , $date);
        });

    }

    # Relations


    public function getImagesAttribute()
    {
        return $this->getMedia("announcement_images")->map(function ($item) {
            return $item->getFullUrl();
        });
    }

    public function store()
    {
        return $this->belongsTo(User::class , "store_id" , "id")->withTrashed();
    }

    public function users(): HasMany
    {
        return $this->hasMany(AnnouncementUser::class , "announcement_id" , "id");
    }
    public function city()
    {
        return $this->belongsTo(City::class );
    }

    public function package()
    {
        return $this->belongsTo(Package::class );
    }

    public function dates(): HasMany
    {
        return $this->hasMany(AnnouncementDate::class , "announcement_id" , "id");
    }
}
