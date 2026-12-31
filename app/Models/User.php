<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPERADMIN = 'superadmin';
    public const ROLE_MANAGER = 'manager';
    public const ROLE_BILLER = 'biller';

    /**
     * @return array<string, string>
     */
    public static function roles(): array
    {
        return [
            self::ROLE_SUPERADMIN => 'Super Admin',
            self::ROLE_MANAGER => 'Manager',
            self::ROLE_BILLER => 'Biller',
        ];
    }

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'billing_counter_id',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function billingCounter(): BelongsTo
    {
        return $this->belongsTo(BillingCounter::class, 'billing_counter_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'biller_id');
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    public function isManager(): bool
    {
        return $this->role === self::ROLE_MANAGER;
    }

    public function isBiller(): bool
    {
        return $this->role === self::ROLE_BILLER;
    }

    public function roleLabel(): string
    {
        return self::roles()[$this->role] ?? ucfirst($this->role);
    }

    public function roleBadgeClass(): string
    {
        return match ($this->role) {
            self::ROLE_SUPERADMIN => 'badge-soft-danger',
            self::ROLE_MANAGER => 'badge-soft-primary',
            default => 'badge-soft-success',
        };
    }
}
