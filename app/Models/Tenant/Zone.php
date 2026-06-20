<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Tenant\RestaurantTable;

class Zone extends Model
{
    protected $table = 'zones';

    protected $guarded = [];

    public function tables(): HasMany
    {
        return $this->hasMany(RestaurantTable::class, 'zone_id');
    }
}
