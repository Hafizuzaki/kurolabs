<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'avatar',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ─── Accessors ──────────────────────────────────
    public function getAvatarAttribute($value)
    {
        if (!$value) {
            return null;
        }
        
        // If it's already a full URL, return as is
        if (str_starts_with($value, 'http')) {
            return $value;
        }
        
        // Return relative path for frontend to prepend /storage/
        return $value;
    }

    // ─── JWT ─────────────────────────────────────────
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [
            'role' => $this->role->slug,
        ];
    }

    // ─── Relationships ───────────────────────────────
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function madingItems(): HasMany
    {
        return $this->hasMany(MadingItem::class);
    }

    public function galeriItems(): HasMany
    {
        return $this->hasMany(Galeri::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function planners(): HasMany
    {
        return $this->hasMany(Planner::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    // ─── Helpers ─────────────────────────────────────
    public function isAdmin(): bool
    {
        return $this->role->slug === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role->slug === 'user';
    }

    public function isViewer(): bool
    {
        return $this->role->slug === 'viewer';
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role->slug, $roles);
    }
}
