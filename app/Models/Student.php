<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Student extends Model
{
    use Audited;

    protected $fillable = [
        'user_id', 'filiere_id', 'matricule', 'first_name', 'last_name', 'gender', 'birth_date', 'birth_place',
        'nationality', 'email', 'phone', 'address', 'photo', 'level', 'academic_year', 'status',
    ];

    protected function casts(): array
    {
        return ['birth_date' => 'date'];
    }

    protected static function booted(): void
    {
        static::creating(function (Student $s) {
            $s->verification_token ??= Str::random(32);
            $s->matricule = $s->matricule ?: static::nextMatricule();
            $s->academic_year = $s->academic_year ?: setting('academic_year');
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function absences(): HasMany
    {
        return $this->hasMany(Absence::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function getInitialsAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->first_name, 0, 1).mb_substr($this->last_name, 0, 1));
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }

    public function levelLabel(): string
    {
        return config("university.levels.{$this->level}.label", $this->level);
    }

    public function semesters(): array
    {
        return config("university.levels.{$this->level}.semesters", []);
    }

    /** Matières du programme de l'étudiant (filière + semestres de son niveau). */
    public function matieresQuery()
    {
        return Matiere::query()->whereHas('module', fn ($q) => $q
            ->where('filiere_id', $this->filiere_id)
            ->whereIn('semester', $this->semesters()));
    }

    public function auditLabel(): string
    {
        return $this->matricule.' — '.$this->full_name;
    }

    public static function nextMatricule(): string
    {
        $n = (int) static::max('id') + 1;
        do {
            $m = date('Y').'-'.str_pad((string) $n++, 4, '0', STR_PAD_LEFT);
        } while (static::where('matricule', $m)->exists());

        return $m;
    }
}
