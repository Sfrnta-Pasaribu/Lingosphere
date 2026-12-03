<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Section extends Model
{
    protected $guarded = ['id'];

    /**
     * Relasi ke model Unit (Satu Section memiliki banyak Unit)
     */
    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }
}