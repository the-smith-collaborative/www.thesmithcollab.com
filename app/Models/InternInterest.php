<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class InternInterest extends Model
{
    protected $fillable = ['name', 'email', 'school', 'link', 'areas', 'availability', 'about'];

    protected function casts(): array
    {
        return ['areas' => 'array'];
    }

    public function conversation(): MorphOne
    {
        return $this->morphOne(Conversation::class, 'submission');
    }
}
