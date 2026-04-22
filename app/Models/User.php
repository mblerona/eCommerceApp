<?php

namespace App\Models;

use App\Domain\IdentityAndAccess\Enums\UserRole;
use App\Domain\ProductCatalog\Models\Vendor;
use App\Domain\Cart\Models\Cart;
use App\Domain\OrderManagement\Models\Order;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasUlids;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
    public function initials(): string
    {
        return collect(explode(' ', $this->name))
            ->map(fn($word) => strtoupper($word[0]))
            ->take(2)
            ->implode('');
    }
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    public function vendor(): HasOne
    {
        return $this->hasOne(Vendor::class);
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isVendor(): bool
    {
        return $this->role === UserRole::Vendor || $this->role === UserRole::BuyerVendor;
    }

    public function isBuyer(): bool
    {
        return $this->role === UserRole::Buyer || $this->role === UserRole::BuyerVendor;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }
}
