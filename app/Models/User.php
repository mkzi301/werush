<?php

declare(strict_types=1);

namespace App\Models;

use App\Domains\Orders\Models\Order;
use App\Domains\User\Models\Address;
use App\Domains\User\Models\Wishlist;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'is_active',
        'status',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'role'              => UserRole::class,
            'is_active'         => 'boolean',
            'status'            => UserStatus::class,
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(\App\Domains\Shop\Models\CartItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(\App\Domains\Reviews\Models\Review::class);
    }

    public function reviewVotes(): HasMany
    {
        return $this->hasMany(\App\Domains\Reviews\Models\ReviewVote::class);
    }

    public function reviewReports(): HasMany
    {
        return $this->hasMany(\App\Domains\Reviews\Models\ReviewReport::class);
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopeAdmins($query): mixed
    {
        return $query->where('role', UserRole::Admin->value);
    }

    public function scopeCustomers($query): mixed
    {
        return $query->where('role', UserRole::Customer->value);
    }

    public function scopeActive($query): mixed
    {
        return $query->where('is_active', true);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isCustomer(): bool
    {
        return $this->role === UserRole::Customer;
    }

    public function isActiveStatus(): bool
    {
        return $this->status === UserStatus::Active;
    }

    public function isSuspended(): bool
    {
        return $this->status === UserStatus::Suspended;
    }

    public function isInactive(): bool
    {
        return $this->status === UserStatus::Inactive;
    }

    public function isDeletedStatus(): bool
    {
        return $this->status === UserStatus::Deleted;
    }

    public function defaultAddress(): ?Address
    {
        return $this->addresses()->where('is_default', true)->first();
    }

    /**
     * Override fresh() to respect SoftDeletes trait in tests and standard queries.
     */
    public function fresh($with = []): ?self
    {
        $fresh = parent::fresh($with);

        if ($fresh && method_exists($fresh, 'trashed') && $fresh->trashed()) {
            return null;
        }

        return $fresh;
    }
}
