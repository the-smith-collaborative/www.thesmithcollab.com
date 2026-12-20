<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Person extends Model
{
    protected $table = 'people';

    protected $fillable = ['name', 'email', 'organization', 'kind', 'status', 'source', 'saved_at'];

    protected function casts(): array
    {
        return ['saved_at' => 'datetime'];
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function latestConversation(): HasOne
    {
        return $this->hasOne(Conversation::class)->latestOfMany('last_message_at');
    }

    /** People staff have saved as a customer or intern. */
    public function scopeInDirectory(Builder $query): void
    {
        $query->whereNotNull('kind');
    }

    public function firstName(): string
    {
        return strtok(trim($this->name), ' ') ?: $this->name;
    }

    public function initials(): string
    {
        return collect(preg_split('/\s+/', trim($this->name)))
            ->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('');
    }

    public function statusLabel(): ?string
    {
        return config("admin.person_statuses.{$this->kind}.{$this->status}");
    }

    /** Save this person to the People directory. */
    public function saveAs(string $kind, ?string $status = null): void
    {
        $statuses = config("admin.person_statuses.{$kind}", []);
        $this->forceFill([
            'kind' => $kind,
            'status' => $status && isset($statuses[$status]) ? $status : ($this->kind === $kind ? $this->status : array_key_first($statuses)),
            'saved_at' => $this->saved_at ?? now(),
        ])->save();
    }
}
