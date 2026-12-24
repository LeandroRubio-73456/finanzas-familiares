<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movement extends Model
{
    public const CATEGORIES = [
        'Alimentación', 'Vivienda', 'Transporte', 'Salud',
        'Educación', 'Servicios', 'Ocio', 'Trabajo', 'Otros',
    ];

    protected $fillable = ['user_id', 'type', 'category', 'description', 'amount_cents', 'occurred_on'];

    protected function casts(): array
    {
        return ['amount_cents' => 'integer', 'occurred_on' => 'date'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
