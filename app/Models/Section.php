<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'data'])]
class Section extends Model
{
    protected function casts(): array
    {
        return [
            'data' => 'array',
        ];
    }
}
