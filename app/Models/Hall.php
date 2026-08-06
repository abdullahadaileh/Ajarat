<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hall extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'description', 'price', 
        'capacity', 'image', 'is_active'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    protected static function booted(): void
    {
        static::addGlobalScope('tenant_isolation', function (Builder $builder) {

        if (auth()->check() && auth()->user()->isOwner()) {
                $builder->where('user_id', auth()->id());
            }
        });

        static::creating(function ($hall) {
            if (auth()->check() && auth()->user()->isOwner()) {
                $hall->user_id = auth()->id();
            }
        });
    }
}