<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use Audited;

    protected $fillable = ['code', 'name', 'description', 'head_id'];

    public function filieres(): HasMany
    {
        return $this->hasMany(Filiere::class);
    }

    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class);
    }

    public function head(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'head_id');
    }
}
