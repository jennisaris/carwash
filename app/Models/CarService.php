<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CarService extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'price',
        'about',
        'photo',
        'duration_in_hour',
    ];

    protected $casts = [
        'price' => 'integer',
        'duration_in_hour' => 'integer',
    ];

    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    public function carStores(): BelongsToMany
    {
        return $this->belongsToMany(CarStore::class, 'store_services')
                    ->withPivot('id', 'deleted_at')
                    ->withTimestamps();
    }

    public function storeServices(): HasMany
    {
        return $this->hasMany(StoreService::class);
    }

    public function bookingTransactions(): HasMany
    {
        return $this->hasMany(BookingTransaction::class);
    }
}
