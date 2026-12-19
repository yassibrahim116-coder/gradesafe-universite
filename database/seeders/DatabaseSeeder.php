<?php

namespace Database\Seeders;

use App\Models\Absence;
use App\Models\Announcement;
use App\Models\Department;
use App\Models\Filiere;
use App\Models\Grade;
use App\Models\Matiere;
use App\Models\Module;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TimetableSlot;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Données de démonstration : départements, filières, modules, matières,
 * enseignants, étudiants, notes, emploi du temps, annonces, absences.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026); // données reproductibles

        foreach (config('university.defaults') as $key => $value) {
            Setting::write($key, (string) $value);
        }
        $year = setting('academic_year');

        // ---- Comptes de gestion ----
        User::create(['name' => 'Jean Dupont', 'email' => 'admin@gradesafe.local', 'role' => 'admin', 'status' => 'actif', 'phone' => '+221 77 000 00 01', 'password' => 'GradeSafe2026!']);
        User::create(['name' => 'Rokhaya Mbaye', 'email' => 'scolarite@gradesafe.local', 'role' => 'scolarite', 'status' => 'actif', 'phone' => '+221 77 000 00 02', 'password' => 'Scolarite2026!']);

        // ---- Départements ----
        $departments = [];
        foreach ([
            'INFO' => ['Informatique', 'Informatique, réseaux et génie logiciel.'],
            'TECH' => ['Technologie', 'Génie civil, génie électrique et sciences de l\'ingénieur.'],
            'SEG' => ['Sciences économiques et de gestion', 'Management, finance, comptabilité et économie.'],
            'MATH' => ['Mathématiques et physique', 'Mathématiques fondamentales et appliquées.'],
            'LANG' => ['Langues et communication', 'Langues vivantes, expression et communication.'],
        ] as $code => [$name, $desc]) {
            $departments[$code] = Department::create(['code' => $code, 'name' => $name, 'description' => $desc]);
        }

        // ---- Enseignants (avec compte) ----
        $teacherDefs = [
            ['INFO', 'Pr.', 'Mamadou', 'Diop', 'Systèmes distribués'],
            ['INFO', 'Dr.', 'Aïssatou', 'Ndiaye', 'Bases de données'],
            ['INFO', 'Dr.', 'Ibrahima', 'Gueye', 'Réseaux et sécurité'],
            ['INFO', 'Pr.', 'Cheikh', 'Fall', 'Intelligence artificielle'],
            ['TECH', 'Dr.', 'Mariama', 'Sarr', 'Structures et matériaux'],
            ['TECH', 'Pr.', 'Abdoulaye', 'Seck', 'Électrotechnique'],
            ['SEG', 'Pr.', 'Fatou', 'Sy', 'Management stratégique'],
            ['SEG', 'Dr.', 'Khady', 'Thiam', 'Finance d\'entreprise'],
            ['SEG', 'Dr.', 'Ousmane', 'Ba', 'Économie du développement'],
            ['MATH', 'Dr.', 'Aminata', 'Cissé', 'Analyse numérique'],
            ['MATH', 'Dr.', 'Moussa', 'Kane', 'Probabilités et statistiques'],
            ['LANG', 'Pr.', 'Ndèye', 'Faye', 'Anglais de spécialité'],
        ];
        $teachersByDept = [];
        foreach ($teacherDefs as $i => [$dept, $title, $first, $last, $speciality]) {
            $email = $i === 0 ? 'enseignant@gradesafe.local' : Str::slug($first.'.'.$last, '.').'@gradesafe.local';
            $user = User::create(['name' => "$first $last", 'email' => $email, 'role' => 'enseignant', 'status' => 'actif', 'password' => 'Enseignant2026!']);
            $teacher = Teacher::create([
                'user_id' => $user->id, 'department_id' => $departments[$dept]->id, 'matricule' => 'ENS-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'title' => $title, 'first_name' => $first, 'last_name' => $last, 'email' => $email,
                'phone' => '+221 77 1'.str_pad((string) (10 + $i), 2, '0').' 00 '.str_pad((string) (10 + $i), 2, '0'), 'speciality' => $speciality,
            ]);
            $teachersByDept[$dept][] = $teacher;
        }
        foreach ($departments as $code => $d) {
            $d->update(['head_id' => $teachersByDept[$code][0]->id]);
        }

        // ---- Filières ----
        $filieres = [];
        foreach ([
            ['GI', 'INFO', 'Génie Informatique', 'Licence', 120],
            ['RT', 'INFO', 'Réseaux et Télécommunications', 'Licence', 80],
            ['GL', 'INFO', 'Génie Logiciel', 'Master', 40],
            ['GC', 'TECH', 'Génie Civil', 'Licence', 80],
            ['GE', 'TECH', 'Génie Électrique', 'Licence', 60],
            ['MGT', 'SEG', 'Management', 'Licence', 100],
            ['FC', 'SEG', 'Finance et Comptabilité', 'Licence', 90],
            ['MAT', 'MATH', 'Mathématiques Appliquées', 'Licence', 60],
        ] as [$code, $dept, $name, $cycle, $cap]) {
            $filieres[$code] = Filiere::create([
                'department_id' => $departments[$dept]->id, 'code' => $code, 'name' => $name, 'cycle' => $cycle,
                'capacity' => $cap, 'status' => 'actif', 'description' => "Filière « $name » — cycle $cycle.",
            ]);
        }

        // ---- Modules et matières ----
        $curriculum = require __DIR__.'/data/curriculum.php';
        $deptOfFiliere = ['GI' => 'INFO', 'RT' => 'INFO', 'GL' => 'INFO', 'GC' => 'TECH', 'GE' => 'TECH', 'MGT' => 'SEG', 'FC' => 'SEG', 'MAT' => 'MATH'];
        $modules = [];
        foreach ($curriculum as $fcode => $semesters) {
            $pool = $teachersByDept[$deptOfFiliere[$fcode]];
            $n = 0;
            foreach ($semesters as $sem => $mods) {
                $idx = 0;
                foreach ($mods as $moduleName => $matieres) {
                    $idx++;
                    $teacher = $pool[$n++ % count($pool)];
                    $module = Module::create([
                        'filiere_id' => $filieres[$fcode]->id, 'teacher_id' => $teacher->id,
                        'code' => $fcode.'-'.substr($sem, 1).str_pad((string) $idx, 2, '0', STR_PAD_LEFT),
                        'name' => $moduleName, 'semester' => $sem, 'credits' => 6, 'status' => 'actif',
                    ]);
                    $modules[] = $module;
                    $letter = 'A';
                    foreach ($matieres as $matiereName => $coef) {
                        Matiere::create([
                            'module_id' => $module->id,
                            'teacher_id' => $letter === 'A' ? $teacher->id : $pool[$n % count($pool)]->id,
                            'code' => $module->code.'-'.$letter++,
                            'name' => $matiereName, 'coefficient' => $coef,
                            'hours_cm' => 20, 'hours_td' => 10, 'hours_tp' => $coef >= 2 ? 10 : 0,
                        ]);
                    }
                }
            }
        }

        // ---- Étudiants ----
        $firstF = ['Awa', 'Fatou', 'Aminata', 'Mariama', 'Khadija', 'Ndèye', 'Aïcha', 'Coumba', 'Rokhaya', 'Sokhna', 'Astou', 'Binta'];
        $firstM = ['Mamadou', 'Ibrahima', 'Cheikh', 'Moussa', 'Ousmane', 'Abdoulaye', 'Pape', 'Modou', 'Samba', 'Alioune', 'Babacar', 'Souleymane'];
        $lasts = ['Diallo', 'Sow', 'Ba', 'Ndiaye', 'Diop', 'Fall', 'Gueye', 'Sarr', 'Sy', 'Seck', 'Thiam', 'Faye', 'Cissé', 'Kane', 'Mbaye', 'Niang', 'Ndao', 'Camara', 'Toure', 'Diouf', 'Samb', 'Badji', 'Sène', 'Lô'];
        $places = ['Dakar', 'Thiès', 'Saint-Louis', 'Kaolack', 'Ziguinchor', 'Touba', 'Mbour', 'Rufisque'];
        $plan = [['GI', 'L1', 4], ['GI', 'L2', 4], ['GI', 'L3', 4], ['RT', 'L1', 6], ['GC', 'L1', 6], ['GE', 'L1', 4], ['MGT', 'L1', 8], ['FC', 'L1', 4], ['MAT', 'L1', 4], ['GL', 'M1', 4]];

        $students = [];
        $i = 0;
        foreach ($plan as [$fcode, $level, $count]) {
            for ($k = 0; $k < $count; $k++, $i++) {
                $female = $i % 2 === 0;
                $first = $female ? $firstF[($i >> 1) % 12] : $firstM[($i >> 1) % 12];
                $last = $lasts[($i * 5 + 3 + intdiv($i, 24) * 11) % 24];
                $baseYear = 2006 - (int) substr($level, 1) + 1 - ($level[0] === 'M' ? 2 : 0);
                $students[] = Student::create([
                    'filiere_id' => $filieres[$fcode]->id,
                    'matricule' => '2026-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                    'first_name' => $first, 'last_name' => $last, 'gender' => $female ? 'F' : 'M',
                    'birth_date' => sprintf('%d-%02d-%02d', $baseYear - 1, 1 + ($i * 5) % 12, 1 + ($i * 7) % 27),
                    'birth_place' => $places[$i % count($places)], 'nationality' => 'Sénégalaise',
                    'email' => Str::slug($first.'.'.$last.'.'.($i + 1), '.').'@gradesafe.local',
                    'phone' => '+221 78 '.str_pad((string) (200 + $i), 3, '0').' '.str_pad((string) (10 + $i), 2, '0').' '.str_pad((string) (30 + $i), 2, '0'),
                    'address' => 'Dakar, Sénégal', 'level' => $level, 'academic_year' => $year, 'status' => 'actif',
                ]);
            }
        }
        $students[array_key_last($students)]->update(['status' => 'inactif']); // un étudiant inactif pour la démo

        // Compte étudiant de démonstration : 1er étudiant de GI L3
        $demo = collect($students)->first(fn ($s) => $s->level === 'L3');
        $demoUser = User::create(['name' => $demo->full_name, 'email' => 'etudiant@gradesafe.local', 'role' => 'etudiant', 'status' => 'actif', 'password' => 'Etudiant2026!']);
        $demo->update(['user_id' => $demoUser->id, 'email' => 'etudiant@gradesafe.local']);

        // ---- Notes ----
        $score = fn () => round(max(3, min(19.5, 11 + mt_rand(-45, 55) / 10)) * 4) / 4;
        foreach ($students as $student) {
            $semesters = $student->semesters();
            foreach ($student->matieresQuery()->with('module')->get() as $matiere) {
                $isDemo = $student->id === $demo->id;
                $roll = mt_rand(0, 99);
                $status = $isDemo
                    ? ($matiere->module->semester === $semesters[0] ? 'valide' : 'en_attente')
                    : ($roll < 70 ? 'valide' : ($roll < 90 ? 'en_attente' : 'rejete'));
                $cc = $score();
                $exam = $status === 'rejete' ? null : $score();
                Grade::create([
                    'student_id' => $student->id, 'matiere_id' => $matiere->id, 'academic_year' => $year,
                    'cc' => $cc, 'exam' => $exam, 'status' => $status,
                    'comment' => $status === 'rejete' ? 'Note d\'examen manquante — scan illisible' : null,
                    'validated_at' => $status === 'en_attente' ? null : now()->subDays(mt_rand(0, 6)),
                ]);
            }
        }

        // ---- Emploi du temps (premier semestre de chaque niveau utilisé) ----
        $rooms = ['Amphi A', 'Amphi B', 'Salle 12', 'Salle 14', 'Labo Info 1', 'Labo Info 2'];
        $times = [['08:00:00', '10:00:00'], ['10:15:00', '12:15:00'], ['14:00:00', '16:00:00'], ['16:15:00', '18:15:00']];
        $busyRoom = [];
        $busyTeacher = [];
        $toSchedule = Matiere::with('module.filiere')->whereHas('module', fn ($q) => $q->whereIn('semester', ['S1', 'S3', 'S5', 'S7']))->orderBy('code')->get();
        foreach ($toSchedule as $m) {
            foreach (range(1, 5) as $day) {
                foreach ($times as $ti => [$s, $e]) {
                    foreach ($rooms as $room) {
                        if (isset($busyRoom["$room|$day|$ti"]) || isset($busyTeacher["{$m->teacher_id}|$day|$ti"])) {
                            continue;
                        }
                        // éviter que toute la filière ait cours le même créneau : une matière par (filière, jour, créneau)
                        if (isset($busyRoom["f{$m->module->filiere_id}|{$m->module->semester}|$day|$ti"])) {
                            continue;
                        }
                        TimetableSlot::create(['matiere_id' => $m->id, 'day' => $day, 'start_time' => $s, 'end_time' => $e, 'room' => $room, 'type' => str_contains($room, 'Labo') ? 'TP' : 'CM']);
                        $busyRoom["$room|$day|$ti"] = true;
                        $busyRoom["f{$m->module->filiere_id}|{$m->module->semester}|$day|$ti"] = true;
                        $busyTeacher["{$m->teacher_id}|$day|$ti"] = true;
                        continue 4;
                    }
                }
            }
        }

        // ---- Absences ----
        $gi = collect($students)->filter(fn ($s) => $s->filiere_id === $filieres['GI']->id)->values();
        for ($a = 0; $a < 15; $a++) {
            $s = $gi[$a % $gi->count()];
            $matiere = $s->matieresQuery()->inRandomOrder()->first();
            Absence::create([
                'student_id' => $s->id, 'matiere_id' => $matiere->id, 'date' => now()->subDays(3 + $a * 2)->toDateString(),
                'hours' => 2, 'justified' => $a % 3 === 0, 'reason' => $a % 3 === 0 ? 'Certificat médical' : null,
            ]);
        }

        // ---- Annonces ----
        $admin = User::where('role', 'admin')->first();
        foreach ([
            ['Rentrée universitaire '.$year, 'La rentrée est fixée au lundi suivant la publication de cet avis. Les étudiants sont invités à finaliser leur inscription auprès de la scolarité.', 'tous', true],
            ['Dépôt des notes de contrôle continu', 'Les enseignants sont priés de saisir les notes de CC sur la plateforme avant la fin du mois. Les notes saisies sont soumises à validation par la scolarité.', 'enseignant', false],
            ['Retrait des cartes d\'étudiant', 'Les cartes d\'étudiant peuvent être imprimées depuis la rubrique « Mes documents ». Présentez-vous à la scolarité pour la validation du cachet.', 'etudiant', false],
            ['Calendrier des examens du premier semestre', 'Le calendrier détaillé sera publié dans la rubrique Emploi du temps. Consultez régulièrement la plateforme.', 'tous', false],
        ] as [$title, $body, $aud, $pin]) {
            Announcement::create(['author_id' => $admin->id, 'title' => $title, 'body' => $body, 'audience' => $aud, 'pinned' => $pin]);
        }
    }
}
