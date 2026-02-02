<?php

namespace App\Models;

use App\Traits\ModelTrait;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AdminNotfication extends Model
{
    use HasFactory, ModelTrait;

    protected $guarded =  [];
    protected $appends = ["users"];
    protected $hidden = ["recipient_user_ids"];
    protected $filters = ["title"];

   protected function casts(): array
    {
        return [
            "recipient_user_ids" =>"array",
            'created_at' => 'datetime:Y-m-d H:i',
        ];
    }
    # Relations

    public function scopeOfTitle(Builder $builder , $title)
    {
        return $builder->where("title_en" , "LIKE" , "%$title%")->orWhere("title_ar" , "LIKE" , "%$title%");
    }
    protected function Users(): Attribute
    {
        return Attribute::make(
            get: fn()=> $this->recipient_user_ids
        );
    }


}
