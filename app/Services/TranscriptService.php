<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\Module;
use App\Models\Student;

/**
 * Calcule le bulletin d'un étudiant pour un semestre.
 * Seules les notes VALIDÉES sont prises en compte.
 */
class TranscriptService
{
    public function build(Student $student, string $semester, ?string $year = null): array
    {
        $year ??= $student->academic_year;
        $pass = (float) config('university.pass_mark');

        $modules = Module::with(['matieres' => fn ($q) => $q->orderBy('code'), 'teacher'])
            ->where('filiere_id', $student->filiere_id)
            ->where('semester', $semester)
            ->where('status', '!=', 'archive')
            ->orderBy('code')->get();

        $grades = Grade::where('student_id', $student->id)
            ->where('academic_year', $year)
            ->where('status', 'valide')
            ->get()->keyBy('matiere_id');

        $rows = [];
        $creditsTotal = 0;
        $weighted = 0.0;
        $creditsWithAvg = 0;
        $complete = $modules->isNotEmpty();
        $creditsEarnedByModule = 0;

        foreach ($modules as $module) {
            $lines = [];
            $points = 0.0;
            $coefTotal = 0.0;
            $missing = false;
            foreach ($module->matieres as $m) {
                $g = $grades->get($m->id);
                $coefTotal += $m->coefficient;
                if ($g && $g->average !== null) {
                    $points += $g->average * $m->coefficient;
                } else {
                    $missing = true;
                }
                $lines[] = ['matiere' => $m, 'cc' => $g?->cc, 'exam' => $g?->exam, 'average' => $g?->average];
            }

            $avg = (! $missing && $coefTotal > 0) ? round($points / $coefTotal, 2) : null;
            $creditsTotal += $module->credits;
            if ($avg === null) {
                $complete = false;
            } else {
                $weighted += $avg * $module->credits;
                $creditsWithAvg += $module->credits;
                if ($avg >= $pass) {
                    $creditsEarnedByModule += $module->credits;
                }
            }
            $rows[] = [
                'module' => $module,
                'lines' => $lines,
                'average' => $avg,
                'validated' => $avg !== null && $avg >= $pass,
            ];
        }

        $average = $complete && $creditsTotal > 0 ? round($weighted / $creditsTotal, 2) : null;
        $provisional = $creditsWithAvg > 0 ? round($weighted / $creditsWithAvg, 2) : null;
        // Compensation LMD : un semestre à moyenne >= 10 acquiert tous ses crédits.
        $creditsEarned = ($average !== null && $average >= $pass) ? $creditsTotal : $creditsEarnedByModule;

        return [
            'semester' => $semester,
            'year' => $year,
            'rows' => $rows,
            'average' => $average,
            'provisional' => $provisional,
            'credits_total' => $creditsTotal,
            'credits_earned' => $creditsEarned,
            'complete' => $complete,
            'decision' => ! $complete ? 'En cours' : ($average >= $pass ? 'Admis' : 'Ajourné'),
            'mention' => $average !== null ? self::mention($average) : null,
        ];
    }

    public static function mention(float $average): string
    {
        return match (true) {
            $average >= 16 => 'Très bien',
            $average >= 14 => 'Bien',
            $average >= 12 => 'Assez bien',
            $average >= 10 => 'Passable',
            default => 'Insuffisant',
        };
    }
}
