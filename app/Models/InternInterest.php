<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternInterest extends Model
{
    protected $fillable = ['name', 'email', 'school', 'link', 'areas', 'availability', 'about'];

    protected function casts(): array
    {
        return ['areas' => 'array'];
    }
}
