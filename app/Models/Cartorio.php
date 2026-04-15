<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cartorio extends Model
{
    use SoftDeletes; // Ativa a lixeira do Laravel

    protected $fillable = ['nome', 'cnpj', 'nome_tabeliao', 'ativo', 'municipio_id'];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function municipio(): BelongsTo
    {
        return $this->belongsTo(Municipio::class);
    }

    // Mutator: Formata o CNPJ automaticamente ao salvar (ex: remove pontos e traços)
    public function setCnpjAttribute($value)
    {
        $this->attributes['cnpj'] = preg_replace('/\D/', '', $value);
    }
}