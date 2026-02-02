<?php

namespace App\Models;

use App\Traits\ModelTrait;
use App\Models\SubscriptionExtention;
use App\Observers\SubscriptionObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

class UserSubscription extends Model
{
    use HasFactory, ModelTrait;
    protected $guarded = [];

    protected $filters = ["status", "start_date", "end_date", "name", "mobile"];

    protected static function booted()
    {
        static::observe(\App\Observers\SubscriptionObserver::class);
    }
    #scopes  // فلتر حسب الحالة
    public function scopeOfStatus(Builder $q, $status)
    {
        return $q->where("status", $status);
    }

    // فلتر حسب اسم المستخدم
    public function scopeOfName(Builder $q, $name)
    {
        return $q->whereHas("user", function ($uq) use ($name) {
            $uq->where("name", "like", "%{$name}%");
        });
    }

    // فلتر حسب رقم الهاتف
    public function scopeOfMobile(Builder $q, $mobile)
    {
        return $q->whereHas("user", function ($uq) use ($mobile) {
            $uq->where("mobile", "like", "%{$mobile}%"); // أو mobile إذا حقل الهاتف اسم مختلف
        });
    }

    // فلتر حسب تاريخ البداية
    public function scopeOfStart_date(Builder $q, $from, $to = null)
    {
        if ($from) {
            $q->whereDate('start_date', '>=', $from);
        }
        if ($to) {
            $q->whereDate('start_date', '<=', $to);
        }
        return $q;
    }

    // فلتر حسب تاريخ الانتهاء
    public function scopeOfEnd_date(Builder $q, $from, $to = null)
    {
        if ($from) {
            $q->whereDate('end_date', '>=', $from);
        }
        if ($to) {
            $q->whereDate('end_date', '<=', $to);
        }
        return $q;
    }
    public function isActive(): bool
    {
        return $this->status === \App\Enum\SubscriptionEnum::ACTIVE;
    }

  public function notActive(): bool
    {
        return $this->status === \App\Enum\SubscriptionEnum::INACTIVE;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function extensions(): HasMany
    {
        return $this->hasMany(SubscriptionExtention::class, "subscription_id", "id");
    }
}
