<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    use Audited;

    protected $fillable = [
        'student_id', 'matiere_id', 'academic_year', 'cc', 'exam', 'average', 'status', 'comment',
        'entered_by', 'validated_by', 'validated_at',
    ];

    protected function casts(): array
    {
        return ['cc' => 'float', 'exam' => 'float', 'average' => 'float', 'validated_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::saving(function (Grade $g) {
            $g->average = ($g->cc === null || $g->exam === null)
                ? null
                : round($g->cc * config('university.weights.cc') + $g->exam * config('university.weights.exam'), 2);
        });
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class);
    }

    public function enteredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entered_by');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function auditLabel(): string
    {
        return 'Note #'.$this->getKey().' (étudiant '.$this->student_id.', matière '.$this->matiere_id.')';
    }
}
