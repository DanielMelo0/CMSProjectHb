<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'gender',
        'figure',
        'rank',
        'auth_ticket',
        'last_online',
        'reg_timestamp',
        'reg_ip',
        'last_ip',
        'motto',
        'credits',
        'vip',
        'pin',
        'reg_date',
        'tag',
        'tag_colour',
        'credits',
        'vip_points',
        'activity_points',
        'seasonal_points',
        'hidden',
        'fake_rank',
        'banner',
        'is_beta',
        'beta_code',
        'vip_expires_at',
        'teamer_at',
        'last_seen_notifications_at'
    ];

    public $timestamps = false;

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'vip_expires_at' => 'datetime',
        'teamer_at' => 'datetime',
        'hidden' => 'boolean',
        'online' => 'boolean',
        'is_beta' => 'boolean'
    ];
}
