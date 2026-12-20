<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MailSyncState extends Model
{
    protected $primaryKey = 'scope_key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['scope_key', 'started_at', 'cursor_at', 'last_success_at', 'last_failure_at', 'last_added', 'last_result'];

    protected function casts(): array
    {
        return ['started_at' => 'datetime', 'cursor_at' => 'datetime', 'last_success_at' => 'datetime', 'last_failure_at' => 'datetime'];
    }
}
