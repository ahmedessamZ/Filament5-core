<?php

namespace App\Models;

use App\Enum\MediaTypes;
use App\Enum\UserStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class User extends Authenticatable implements HasMedia
{

    use HasFactory, Notifiable, HasApiTokens, softDeletes, InteractsWithMedia;


    protected $fillable = [
        'name',
        'email',
        'password',
        'first_name',
        'last_name',
        'phone_code',
        'phone',
        'phone_verified_at',
        'social_id',
        'social_type'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = [
        'account_verified',
        'is_completed',
        'full_phone',
        'full_name'
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(MediaTypes::PROFILE_PICTURE->value)->singleFile();
    }

    public function isSuspended()
    {
        return $this->status == UserStatus::SUSPENDED->value;
    }

    public function getIsCompletedAttribute()
    {
        return $this->first_name !== null && $this->last_name !== null && $this->phone_code !== null && $this->phone !== null;
    }

    public function getFullPhoneAttribute()
    {
        return $this->phone_code . '-' . $this->phone;
    }

    public function getAccountVerifiedAttribute()
    {
        return $this->phone_verified_at !== null;
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->first_name;
    }

    public function isActive()
    {
        return $this->status == UserStatus::ACTIVE->value;
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
            'status'    => 'boolean'
        ];
    }


}
