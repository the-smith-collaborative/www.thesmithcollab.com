<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Person extends Model
{
    protected $table = 'people';

    protected $fillable = ['program_id', 'name', 'email', 'organization', 'kind', 'status', 'source', 'saved_at'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function scopeAccessibleTo(Builder $query, User $user): void
    {
        $query->whereHas('program', fn (Builder $query) => $query->accessibleTo($user));
    }

    public function accessibleToUser(User $user): bool
    {
        return $this->program->accessibleToUser($user);
    }

    protected function casts(): array
    {
        return ['saved_at' => 'datetime'];
    }

    public function roles(): HasMany
    {
        return $this->hasMany(PersonRole::class)->orderBy('kind');
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function latestConversation(): HasOne
    {
        return $this->hasOne(Conversation::class)->ofMany(['last_message_at' => 'max', 'id' => 'max'], fn (Builder $query) => $query->active());
    }

    /** People staff have saved as a customer or intern. */
    public function scopeInDirectory(Builder $query): void
    {
        $query->whereHas('roles');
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

    /** Add or update a role without removing another existing role. */
    public function saveAs(string $kind, ?string $status = null): void
    {
        $statuses = config("admin.person_statuses.{$kind}", []);
        abort_if($statuses === [], 422, 'Unknown People role.');

        DB::transaction(function () use ($kind, $status, $statuses) {
            $role = $this->roles()->firstOrCreate(['kind' => $kind], [
                'status' => array_key_first($statuses), 'saved_at' => now(),
            ]);
            if ($status && isset($statuses[$status])) {
                $role->update(['status' => $status]);
            }
            // The legacy fields remain the most recently selected role for existing integrations.
            $this->forceFill([
                'kind' => $kind, 'status' => $role->status, 'saved_at' => $this->saved_at ?? now(),
            ])->save();
        });
    }

    public function updateRole(string $kind, string $status): void
    {
        $this->roles()->where('kind', $kind)->firstOrFail()->update(['status' => $status]);
        if ($this->kind === $kind) {
            $this->update(['status' => $status]);
        }
    }
}
