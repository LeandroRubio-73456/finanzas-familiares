<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    protected $fillable = ['month', 'amount_cents'];

    protected function casts(): array
    {
        return ['amount_cents' => 'integer'];
    }
}
