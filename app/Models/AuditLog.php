<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = ['user_id', 'action', 'model', 'model_id', 'label'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
