<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Announcement;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\Filiere;
use App\Models\Grade;
use App\Models\Matiere;
use App\Models\Module;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TimetableSlot;
use App\Services\TranscriptService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, TranscriptService $transcripts)
    {
        $user = $request->user();
        $announcements = Announcement::visibleTo($user)->orderByDesc('pinned')->latest()->limit(3)->get();

        if ($user->isStaff()) {
            $averages = Grade::whereNotNull('average')->pluck('average');
            $buckets = ['< 8' => 0, '8 – 10' => 0, '10 – 12' => 0, '12 – 14' => 0, '14 – 16' => 0, '≥ 16' => 0];
            foreach ($averages as $a) {
                $key = match (true) {
                    $a < 8 => '< 8', $a < 10 => '8 – 10', $a < 12 => '10 – 12',
                    $a < 14 => '12 – 14', $a < 16 => '14 – 16', default => '≥ 16',
                };
                $buckets[$key]++;
            }

            return view('dashboard.staff', [
                'announcements' => $announcements,
                'counts' => [
                    'students' => Student::count(), 'teachers' => Teacher::count(), 'departments' => Department::count(),
                    'filieres' => Filiere::count(), 'modules' => Module::count(), 'matieres' => Matiere::count(),
                ],
                'pending' => Grade::where('status', 'en_attente')->count(),
                'validated' => Grade::where('status', 'valide')->count(),
                'rejected' => Grade::where('status', 'rejete')->count(),
                'byFiliere' => Filiere::withCount('students')->orderByDesc('students_count')->get(),
                'buckets' => $buckets,
                'logs' => AuditLog::with('user')->latest()->limit(8)->get(),
                'pendingUsers' => \App\Models\User::where('status', 'en_attente')->count(),
            ]);
        }

        if ($user->role === 'enseignant') {
            $teacher = $user->teacher;
            $matieres = $teacher
                ? Matiere::with('module.filiere')->where('teacher_id', $teacher->id)->orderBy('code')->get()
                : collect();
            $pendingByMatiere = Grade::whereIn('matiere_id', $matieres->pluck('id'))
                ->where('status', 'en_attente')->selectRaw('matiere_id, count(*) as n')->groupBy('matiere_id')->pluck('n', 'matiere_id');
            $slots = TimetableSlot::with('matiere.module')->whereIn('matiere_id', $matieres->pluck('id'))
                ->where('day', now()->dayOfWeekIso)->orderBy('start_time')->get();

            return view('dashboard.teacher', compact('announcements', 'teacher', 'matieres', 'pendingByMatiere', 'slots'));
        }

        // Étudiant
        $student = $user->student;
        $semesters = [];
        $overall = null;
        $slots = collect();
        $recent = collect();
        $absenceHours = 0;
        if ($student) {
            foreach ($student->semesters() as $s) {
                $semesters[] = $transcripts->build($student, $s);
            }
            $avgs = collect($semesters)->pluck('average')->filter(fn ($a) => $a !== null);
            $overall = $avgs->isNotEmpty() ? round($avgs->avg(), 2) : null;
            $matiereIds = $student->matieresQuery()->pluck('id');
            $slots = TimetableSlot::with('matiere')->whereIn('matiere_id', $matiereIds)
                ->where('day', now()->dayOfWeekIso)->orderBy('start_time')->get();
            $recent = Grade::with('matiere')->where('student_id', $student->id)->where('status', 'valide')->latest('validated_at')->limit(5)->get();
            $absenceHours = Absence::where('student_id', $student->id)->where('justified', false)->sum('hours');
        }

        return view('dashboard.student', compact('announcements', 'student', 'semesters', 'overall', 'slots', 'recent', 'absenceHours'));
    }
}
