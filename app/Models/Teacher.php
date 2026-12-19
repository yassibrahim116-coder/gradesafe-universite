<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    use Audited;

    protected $fillable = ['user_id', 'department_id', 'matricule', 'title', 'first_name', 'last_name', 'email', 'phone', 'speciality', 'status'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function matieres(): HasMany
    {
        return $this->hasMany(Matiere::class);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function getDisplayNameAttribute(): string
    {
        return trim($this->title.' '.$this->first_name.' '.$this->last_name);
    }

    public function auditLabel(): string
    {
        return $this->display_name;
    }

    public static function nextMatricule(): string
    {
        $n = (int) static::max('id') + 1;
        do {
            $m = 'ENS-'.str_pad((string) $n++, 4, '0', STR_PAD_LEFT);
        } while (static::where('matricule', $m)->exists());

        return $m;
    }
}
