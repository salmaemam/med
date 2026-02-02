<?php

namespace App\Models;
use App\Traits\ModelTrait;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Casts\Attribute;

class FinancialReport extends Model implements HasMedia
{    use ModelTrait,InteractsWithMedia;
 //   use HasTranslations;
    protected $table = "financial_transactions";
    protected $guarded = [];
    protected $appends = ["package_name" , "number_days" , "number_attendance"];
    protected $filters = ["user_name" ,"mobile_number" , "type" , "transactionable_type" , "from" , "to"];


     protected function casts(): array
    {
        return [
            'created_at' => 'datetime:Y-m-d H:i',
        ];
    }

    public function scopeOfUser_name(Builder $q, $user_name)
    {
        return $q->where("user_name", "LIKE","%".$user_name."%");
    }

     public function scopeOfMobile_number(Builder $q, $mobile_number)
    {
        return $q->where("mobile_number", "LIKE","%".$mobile_number."%");
    }

       public function scopeOfType(Builder $q, $type)
    {
        return $q->where("type", "LIKE","%".$type."%");
    }

         public function scopeOfTransactionable_type(Builder $q, $transactionable_type)
    {
        return $q->where("transactionable_type", "LIKE","%".$transactionable_type."%");
    }
   // فلتر حسب تاريخ البداية
    public function scopeOfFrom(Builder $q, $from, $to = null)
    {
        if ($from) {
            $q->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $q->whereDate('created_at', '<=', $to);
        }
        return $q;
    }

    // فلتر حسب تاريخ الانتهاء
    public function scopeOfTo(Builder $q, $from, $to = null)
    {
        if ($from) {
            $q->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $q->whereDate('created_at', '<=', $to);
        }
        return $q;
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactionable()
    {
        return $this->morphTo();
    }


    public function packageName(): Attribute
    {
        return Attribute::make(
            get: fn()=> $this->transactionable_type != "Announcement" ? "subscription": $this->transactionable?->package?->name 
        );
    }

    public function numberDays(): Attribute
    {
        return Attribute::make(
            get: fn()=> $this->transactionable_type != "Announcement" ? "30": $this->transactionable?->dates?->count() 
        );
    }

    public function numberAttendance(): Attribute
    {
        return Attribute::make(
            get: fn()=> $this->transactionable_type != "Announcement" ? null : $this->transactionable?->package?->users_count
        );
    }
}
