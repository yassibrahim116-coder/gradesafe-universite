<?php

use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\GradeEntryController;
use App\Http\Controllers\GradeImportController;
use App\Http\Controllers\GradeValidationController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('welcome'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
});

Route::post('/deconnexion', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/verification/{token}', [DocumentController::class, 'verify'])->name('documents.verify');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/tableau-de-bord', DashboardController::class)->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/mot-de-passe', [ProfileController::class, 'password'])->name('profile.password');

    Route::get('/annonces', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/emploi-du-temps', [TimetableController::class, 'index'])->name('timetable.index');
    Route::get('/absences', [AbsenceController::class, 'index'])->name('absences.index');

    // ---- Étudiant ----
    Route::middleware('role:etudiant')->group(function () {
        Route::get('/mes-notes', [GradeEntryController::class, 'mine'])->name('grades.mine');
        Route::get('/mes-documents', [DocumentController::class, 'index'])->name('documents.index');
    });
    // Documents : staff (tous) ou étudiant (le sien) — contrôlé dans le contrôleur
    Route::get('/etudiants/{student}/bulletin', [DocumentController::class, 'bulletin'])->name('documents.bulletin');
    Route::get('/etudiants/{student}/carte', [DocumentController::class, 'card'])->name('documents.card');
    Route::get('/etudiants/{student}/attestation', [DocumentController::class, 'certificate'])->name('documents.certificate');

    // ---- Enseignant + staff ----
    Route::middleware('role:admin,scolarite,enseignant')->group(function () {
        Route::get('/saisie-notes', [GradeEntryController::class, 'index'])->name('grades.entry');
        Route::get('/saisie-notes/{matiere}', [GradeEntryController::class, 'show'])->name('grades.entry.show');
        Route::post('/saisie-notes/{matiere}', [GradeEntryController::class, 'save'])->name('grades.entry.save');

        Route::get('/import-notes', [GradeImportController::class, 'index'])->name('grades.import');
        Route::post('/import-notes/csv', [GradeImportController::class, 'csv'])->name('grades.import.csv');
        Route::post('/import-notes/scan', [GradeImportController::class, 'scan'])->name('grades.import.scan');
        Route::get('/import-notes/modele/{matiere}', [GradeImportController::class, 'template'])->name('grades.import.template');
        Route::get('/feuilles/{sheet}', [GradeImportController::class, 'download'])->name('grades.sheets.download');

        Route::get('/absences/nouvelle', [AbsenceController::class, 'create'])->name('absences.create');
        Route::post('/absences', [AbsenceController::class, 'store'])->name('absences.store');
        Route::patch('/absences/{absence}/justifier', [AbsenceController::class, 'justify'])->name('absences.justify');
        Route::delete('/absences/{absence}', [AbsenceController::class, 'destroy'])->name('absences.destroy');
    });

    // ---- Administration scolaire (admin + scolarité) ----
    Route::middleware('role:admin,scolarite')->group(function () {
        Route::resource('departements', DepartmentController::class)->except('show')->names('departments')->parameters(['departements' => 'department']);
        Route::resource('filieres', FiliereController::class)->names('filieres')->parameters(['filieres' => 'filiere']);
        Route::resource('modules', ModuleController::class)->except('show')->names('modules')->parameters(['modules' => 'module']);
        Route::resource('matieres', MatiereController::class)->except('show')->names('matieres')->parameters(['matieres' => 'matiere']);
        Route::resource('etudiants', StudentController::class)->names('students')->parameters(['etudiants' => 'student']);
        Route::resource('enseignants', TeacherController::class)->except('show')->names('teachers')->parameters(['enseignants' => 'teacher']);

        Route::resource('annonces', AnnouncementController::class)->except(['index', 'show'])->names('announcements')->parameters(['annonces' => 'announcement']);
        Route::resource('emploi-du-temps', TimetableController::class)->except(['index', 'show'])->names('timetable')->parameters(['emploi-du-temps' => 'slot']);

        Route::get('/validation-notes', [GradeValidationController::class, 'index'])->name('grades.validation');
        Route::post('/validation-notes', [GradeValidationController::class, 'apply'])->name('grades.validation.apply');

        Route::get('/exportation', [ExportController::class, 'index'])->name('export.index');
        Route::get('/exportation/etudiants', [ExportController::class, 'students'])->name('export.students');
        Route::get('/exportation/notes', [ExportController::class, 'grades'])->name('export.grades');
    });

    // ---- Administrateur ----
    Route::middleware('role:admin')->group(function () {
        Route::resource('utilisateurs', UserController::class)->except('show')->names('users')->parameters(['utilisateurs' => 'user']);
        Route::patch('/utilisateurs/{user}/statut', [UserController::class, 'status'])->name('users.status');
        Route::get('/parametres', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/parametres', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/journal-audit', [AuditLogController::class, 'index'])->name('audit.index');
    });
});
