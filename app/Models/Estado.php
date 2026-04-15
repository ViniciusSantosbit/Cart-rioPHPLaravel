<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Estado extends Model
{
    public $timestamps = false; // Como estados não mudam sempre, desativamos os timestamps
    protected $fillable = ['nome', 'sigla'];

    public function municipios(): HasMany
    {
        return $this->hasMany(Municipio::class);
    }
}