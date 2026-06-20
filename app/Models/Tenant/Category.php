<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'categories';

    protected $guarded = [];

    public function dishes(): HasMany
    {
        return $this->hasMany(Dish::class);
    }
}
