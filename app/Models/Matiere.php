<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Matiere extends Model
{
    use Audited;

    protected $fillable = ['module_id', 'teacher_id', 'code', 'name', 'coefficient', 'hours_cm', 'hours_td', 'hours_tp'];

    protected function casts(): array
    {
        return ['coefficient' => 'float'];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function slots(): HasMany
    {
        return $this->hasMany(TimetableSlot::class);
    }

    /** Étudiants actifs concernés par cette matière (filière + niveaux du semestre du module). */
    public function enrolledStudents()
    {
        return Student::query()
            ->where('filiere_id', $this->module->filiere_id)
            ->whereIn('level', Module::levelsForSemester($this->module->semester))
            ->where('status', 'actif')
            ->orderBy('last_name')->orderBy('first_name');
    }

    public function totalHours(): int
    {
        return $this->hours_cm + $this->hours_td + $this->hours_tp;
    }
}
