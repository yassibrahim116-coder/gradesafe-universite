<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    use Audited;

    protected $fillable = ['filiere_id', 'teacher_id', 'code', 'name', 'semester', 'credits', 'status', 'description'];

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function matieres(): HasMany
    {
        return $this->hasMany(Matiere::class);
    }

    /** Niveaux (L1, L2…) dont le programme contient ce semestre. */
    public static function levelsForSemester(string $semester): array
    {
        return collect(config('university.levels'))
            ->filter(fn ($l) => in_array($semester, $l['semesters'], true))
            ->keys()->all();
    }
}
