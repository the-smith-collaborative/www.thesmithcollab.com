<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class ContactSubmission extends Model
{
    protected $fillable = ['program_id', 'name', 'email', 'organization', 'stage', 'budget', 'message'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function conversation(): MorphOne
    {
        return $this->morphOne(Conversation::class, 'submission');
    }
}
