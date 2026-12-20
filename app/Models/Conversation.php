<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

class Conversation extends Model
{
    public const DISPOSITIONS = ['active' => 'Inbox', 'spam' => 'Spam', 'trash' => 'Trash'];

    protected $fillable = ['program_id', 'person_id', 'type', 'status', 'stage', 'subject', 'graph_conversation_id', 'assigned_to', 'last_message_at'];

    protected static function booted(): void
    {
        static::creating(function (Conversation $conversation) {
            $conversation->reply_reference ??= 'r'.Str::random(31);
        });
    }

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
        return ['last_message_at' => 'datetime', 'disposition_changed_at' => 'datetime'];
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function submission(): MorphTo
    {
        return $this->morphTo();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('sent_at')->orderBy('id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class)->latest();
    }

    public function notification(): HasOne
    {
        return $this->hasOne(IntakeNotification::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(ConversationEvent::class)->latest()->orderByDesc('id');
    }

    public function isActive(): bool
    {
        return ($this->disposition ?? 'active') === 'active';
    }

    public function dispositionLabel(): string
    {
        return self::DISPOSITIONS[$this->disposition ?? 'active'];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('disposition', 'active');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function isInternship(): bool
    {
        return $this->type === 'internship';
    }

    /** New, or the person wrote back and we haven't answered. */
    public function scopeNeedsReply(Builder $query): void
    {
        $query->active()->whereIn('status', ['new', 'waiting_on_us']);
    }

    public function statusLabel(): string
    {
        return config("admin.statuses.{$this->status}", ucfirst($this->status));
    }

    public function stageLabel(): ?string
    {
        return $this->stage ? config("admin.stages.{$this->stage}") : null;
    }

    /** The tag in email subjects that ties replies back to this conversation. */
    public function tag(): string
    {
        return '[SC-'.($this->reply_reference ?? $this->id).']';
    }

    public function initialSubject(): string
    {
        return str_contains($this->subject, $this->tag()) ? $this->subject : "{$this->subject} {$this->tag()}";
    }

    public function replySubject(): string
    {
        $subject = str_starts_with($this->subject, 'Re: ') ? $this->subject : "Re: {$this->subject}";

        return str_contains($subject, $this->tag()) ? $subject : "{$subject} {$this->tag()}";
    }

    /** The newest email from the person that came through hello@, used to thread replies. */
    public function latestInboundEmail(): ?Message
    {
        return $this->messages()->reorder()->where('direction', 'in')->whereNotNull('graph_message_id')->latest('sent_at')->first();
    }
}
