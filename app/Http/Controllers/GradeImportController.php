<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\GradeSheet;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GradeImportController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $matieres = Matiere::with('module')->orderBy('code')
            ->when(! $user->isStaff(), fn ($q) => $q->where('teacher_id', $user->teacher?->id))
            ->get();
        $sheets = GradeSheet::with(['matiere', 'uploader'])->latest()
            ->when(! $user->isStaff(), fn ($q) => $q->whereIn('matiere_id', $matieres->pluck('id')))
            ->limit(15)->get();

        return view('grades.import', [
            'matieres' => $matieres->mapWithKeys(fn ($m) => [$m->id => $m->code.' — '.$m->name.' ('.$m->module->semester.')']),
            'sheets' => $sheets,
            'report' => session('import_report'),
        ]);
    }

    public function csv(Request $request)
    {
        $request->validate([
            'matiere_id' => ['required', 'exists:matieres,id'],
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);
        $matiere = Matiere::with('module')->findOrFail($request->matiere_id);
        abort_unless(GradeEntryController::canGrade($request->user(), $matiere), 403);

        $year = setting('academic_year');
        $students = $matiere->enrolledStudents()->get()->keyBy('matricule');
        $lines = preg_split('/\R/u', ltrim((string) file_get_contents($request->file('file')->getRealPath()), "\xEF\xBB\xBF"));
        $imported = 0;
        $errors = [];

        foreach ($lines as $i => $line) {
            if (trim($line) === '') {
                continue;
            }
            $cells = str_getcsv($line, substr_count($line, ';') >= substr_count($line, ',') ? ';' : ',');
            $matricule = trim($cells[0] ?? '');
            $cc = $this->num($cells[1] ?? '');
            $exam = $this->num($cells[2] ?? '');

            if ($i === 0 && ! $students->has($matricule) && ! is_numeric(str_replace(',', '.', (string) ($cells[1] ?? '')))) {
                continue; // ligne d'en-tête
            }
            $student = $students->get($matricule);
            if (! $student) {
                $errors[] = 'Ligne '.($i + 1).' : matricule « '.$matricule.' » inconnu ou non inscrit à cette matière.';

                continue;
            }
            if (($cc === false) || ($exam === false) || ($cc !== null && ($cc < 0 || $cc > 20)) || ($exam !== null && ($exam < 0 || $exam > 20))) {
                $errors[] = 'Ligne '.($i + 1).' : notes invalides pour '.$matricule.' (valeurs entre 0 et 20).';

                continue;
            }
            if ($cc === null && $exam === null) {
                continue;
            }
            $grade = Grade::firstOrNew(['student_id' => $student->id, 'matiere_id' => $matiere->id, 'academic_year' => $year]);
            if ($grade->status === 'valide' && ! $request->user()->isStaff()) {
                $errors[] = 'Ligne '.($i + 1).' : note de '.$matricule.' déjà validée (verrouillée).';

                continue;
            }
            $grade->fill(['cc' => $cc, 'exam' => $exam, 'status' => 'en_attente', 'entered_by' => $request->user()->id, 'validated_by' => null, 'validated_at' => null, 'comment' => null])->save();
            $imported++;
        }

        return redirect()->route('grades.import')
            ->with('success', "{$imported} note(s) importée(s) pour {$matiere->name} — en attente de validation.")
            ->with('import_report', $errors);
    }

    public function scan(Request $request)
    {
        $request->validate([
            'matiere_id' => ['required', 'exists:matieres,id'],
            'sheet' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'note' => ['nullable', 'string', 'max:190'],
        ]);
        $matiere = Matiere::with('module')->findOrFail($request->matiere_id);
        abort_unless(GradeEntryController::canGrade($request->user(), $matiere), 403);

        $file = $request->file('sheet');
        GradeSheet::create([
            'matiere_id' => $matiere->id,
            'uploaded_by' => $request->user()->id,
            'academic_year' => setting('academic_year'),
            'original_name' => $file->getClientOriginalName(),
            'path' => $file->store('grade-sheets'),
            'size' => $file->getSize(),
            'note' => $request->note,
        ]);

        return back()->with('success', 'Feuille de notes archivée. Saisissez ou importez les notes correspondantes.');
    }

    public function template(Request $request, Matiere $matiere)
    {
        abort_unless(GradeEntryController::canGrade($request->user(), $matiere), 403);
        $students = $matiere->enrolledStudents()->get();

        return response()->streamDownload(function () use ($students) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['matricule', 'cc', 'examen', 'nom'], ';');
            foreach ($students as $s) {
                fputcsv($out, [$s->matricule, '', '', $s->full_name], ';');
            }
            fclose($out);
        }, 'modele-notes-'.$matiere->code.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function download(Request $request, GradeSheet $sheet)
    {
        $sheet->load('matiere.module');
        abort_unless(GradeEntryController::canGrade($request->user(), $sheet->matiere), 403);
        abort_unless(Storage::exists($sheet->path), 404);

        return Storage::download($sheet->path, $sheet->original_name);
    }

    /** @return float|null|false  null = vide, false = invalide */
    private function num(mixed $v): float|null|false
    {
        $v = trim(str_replace(',', '.', (string) $v));
        if ($v === '') {
            return null;
        }

        return is_numeric($v) ? (float) $v : false;
    }
}
