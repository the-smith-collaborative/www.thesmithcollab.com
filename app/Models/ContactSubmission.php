<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class ContactSubmission extends Model
{
    protected $fillable = ['name', 'email', 'organization', 'stage', 'budget', 'message'];

    public function conversation(): MorphOne
    {
        return $this->morphOne(Conversation::class, 'submission');
    }
}
