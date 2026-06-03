<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    protected $fillable = [
        'name',
        'phone',
    ];

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }
}
