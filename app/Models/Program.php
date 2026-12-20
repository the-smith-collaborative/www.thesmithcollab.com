<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Program extends Model
{
    protected $fillable = ['name', 'slug', 'kind', 'is_active', 'contact_enabled', 'internship_enabled'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'contact_enabled' => 'boolean', 'internship_enabled' => 'boolean'];
    }

    public function scopeAccessibleTo(Builder $query, User $user): void
    {
        if (! $user->isAdministrator()) {
            $query->where(function (Builder $query) use ($user) {
                $query->where('slug', 'general')->orWhereIn('id', DB::table('program_staff')
                    ->where('email', strtolower($user->email))->select('program_id'));
            });
        }
    }

    public function accessibleToUser(User $user): bool
    {
        return static::accessibleTo($user)->whereKey($this->id)->exists();
    }

    public function permitsIntake(string $type): bool
    {
        return $this->is_active && ($type === 'internship' ? $this->internship_enabled : $this->contact_enabled);
    }
}
