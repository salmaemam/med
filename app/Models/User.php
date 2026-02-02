<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enum\UserTypeEnum;
use App\Models\SubSection;
use App\Traits\ModelTrait;
use App\Traits\Walletable;
use App\Models\DeviceToken;
use App\Models\Transaction;
use App\Models\UserDetails;
use App\Enum\SubscriptionEnum;
use App\Models\UserSubscription;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use App\Models\AuthenticatableOtp;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Symfony\Component\Stopwatch\Section;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements HasMedia
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;
    use SoftDeletes;
    use InteractsWithMedia;
    use HasRoles;
    use Walletable;
    use ModelTrait;

    protected $guarded = ['avatar'];

    protected $hidden = [
        'password',
        'remember_token',
        "updated_at",
        "deleted_at",
        "email_verified_at",
        "sms",
        "latest_o_t_p_token",

    ];

    protected $appends = [
        "image","has_details"

    ];


    protected $filters
    = [
        'id',
        "mobile",
        'name',
        'email',
        'type',
        'is_active',
        "type",
        "status",
       
    ];
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function scopeOfStatus(Builder $q, $status)
    {
        return $q->where("is_active", $status);
    }

    public function scopeOfName(Builder $q, $name)
    {
        return $q->where("name", "LIKE", "%$name%");
    }

    public function scopeOfNational_id(Builder $q, $id)
    {

        return $q->where("nationalId", $id);

    }
    public function scopeOfMobile(Builder $q, $mobile)
    {
        return $q->where("mobile",  $mobile);
    }

    public function scopeOfEmail(Builder $q, $email)
    {
        return $q->where("email", $email);
    }

    public function scopeOfType(Builder $q, $type)
    {
        return $q->where("type", $type);
    }

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('avatar')
            ->singleFile()
            ->useDisk(env('FILESYSTEM_DISK') ?? 'public');
    }
    public function isActive(): bool
    {
        return $this->is_active ?? 1;
    }

    protected function avatar(): Attribute
    {
        return Attribute::make(
            get: fn($value) => ($this->getFirstMediaUrl('avatar') != '' ? $this->getFirstMediaUrl('avatar') : asset('assets/avatar.png')),
        );
    }

    public function UserDetails(): HasOne
    {
        return $this->hasOne(UserDetails::class);
    }
    protected function password(): Attribute
    {
        return Attribute::make(
            set: fn($value) => (Hash::make($value)),
        );
    }

    # Relations
    public function deviceTokens(): MorphMany
    {
        return $this->morphMany(DeviceToken::class, 'tokenable');
    }
    public function latestOTPToken(): MorphOne
    {
        return $this->morphOne(AuthenticatableOtp::class, 'authenticatable')->latestOfMany();
    }
    #Relation
 

    public function OTPTokens(): MorphMany
    {
        return $this->morphMany(AuthenticatableOtp::class, 'authenticatable')->whereActive(true)->latest();
    }

    #Relations

    public function transactions()
    {
        return $this->morphMany(Transaction::class, 'transactionable');
    }

    public function image(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->getUserImage()

        );
    }

    public function getUserImage(): string
    {

        return match ($this->type) {
            UserTypeEnum::DOCTOR =>
            $this->getFirstMediaUrl('client-image') ?: url('public/avatar.png'),

            UserTypeEnum::ADMIN =>
            $this->getFirstMediaUrl('admin-image') ?: url('public/assets/avatar.png'),

            default =>
            url('public/assets/avatar.png')
        };
    }
 
    #scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function scopeFilter($query)
    {
        return $query
            ->when(request()->filled('mobile'), fn($q) => $q->where('mobile', request('mobile')))
            ->when(request()->filled('start_date'), fn($q) => $q->whereDate('created_at', '>=', request('start_date')))
            ->when(request()->filled('end_date'), fn($q) => $q->whereDate('created_at', '<=', request('end_date')));
    }

      public function details()
    {
        return $this->hasOne(UserDetails::class);
    }

    // attribute to check if user has details
    public function getHasDetailsAttribute(): bool
    {
        return $this->details()->exists();
    } 

   public function section(): BelongsTo
{
    return $this->belongsTo(Section::class);
}

public function subSection(): BelongsTo
{
    return $this->belongsTo(SubSection::class); 
}
}
