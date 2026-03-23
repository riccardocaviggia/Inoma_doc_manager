<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'twofa_secret_key',
        'twofa_recovery_codes',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'twofa_secret_key',
        'twofa_recovery_codes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'twofa_recovery_codes' => 'array',
        ];
    }

    protected $appends = [
        'twofa_enabled',
        'is_admin',
    ];



    public function getTwoEnabledAttribute()
    {
        return !empty($this->twofa_secret_key);
    }

    public function getTwofaEnabledAttribute()
    {
        return !empty($this->twofa_secret_key);
    }

    public function documents() {
        return $this->hasMany(Document::class);
    }

    public function starredDocuments() {
        return $this->belongsToMany(StarredDocs::class);
    }

    public function isAdministrator() {
        return (bool) $this->is_administrator;
    }

    public function getIsAdminAttribute(): bool
    {
        return $this->hasRole('admin');
    }
}
