<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonRole extends Model
{
    protected $fillable = ['person_id', 'kind', 'status', 'saved_at'];

    protected function casts(): array
    {
        return ['saved_at' => 'datetime'];
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function statusLabel(): ?string
    {
        return config("admin.person_statuses.{$this->kind}.{$this->status}");
    }
}
