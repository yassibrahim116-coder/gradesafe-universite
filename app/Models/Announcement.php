<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    use Audited;

    protected $fillable = ['author_id', 'title', 'body', 'audience', 'pinned'];

    protected function casts(): array
    {
        return ['pinned' => 'boolean'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** Annonces visibles par un utilisateur selon son rôle. */
    public function scopeVisibleTo($query, User $user)
    {
        if ($user->isStaff()) {
            return $query;
        }

        return $query->whereIn('audience', ['tous', $user->role]);
    }
}
