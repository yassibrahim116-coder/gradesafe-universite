<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $t) {
            $t->id();
            $t->foreignId('student_id')->constrained()->cascadeOnDelete();
            $t->foreignId('matiere_id')->constrained()->cascadeOnDelete();
            $t->string('academic_year', 9);
            $t->decimal('cc', 4, 2)->nullable();
            $t->decimal('exam', 4, 2)->nullable();
            $t->decimal('average', 4, 2)->nullable();
            $t->string('status', 20)->default('en_attente'); // en_attente | valide | rejete
            $t->string('comment')->nullable();
            $t->foreignId('entered_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('validated_at')->nullable();
            $t->timestamps();
            $t->unique(['student_id', 'matiere_id', 'academic_year']);
        });

        Schema::create('grade_sheets', function (Blueprint $t) {
            $t->id();
            $t->foreignId('matiere_id')->constrained()->cascadeOnDelete();
            $t->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->string('academic_year', 9);
            $t->string('original_name');
            $t->string('path');
            $t->unsignedBigInteger('size')->default(0);
            $t->string('note')->nullable();
            $t->timestamps();
        });

        Schema::create('timetable_slots', function (Blueprint $t) {
            $t->id();
            $t->foreignId('matiere_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('day');
            $t->time('start_time');
            $t->time('end_time');
            $t->string('room', 60);
            $t->string('type', 4)->default('CM');
            $t->timestamps();
        });

        Schema::create('absences', function (Blueprint $t) {
            $t->id();
            $t->foreignId('student_id')->constrained()->cascadeOnDelete();
            $t->foreignId('matiere_id')->constrained()->cascadeOnDelete();
            $t->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->date('date');
            $t->unsignedTinyInteger('hours')->default(2);
            $t->boolean('justified')->default(false);
            $t->string('reason')->nullable();
            $t->timestamps();
        });

        Schema::create('announcements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('title');
            $t->text('body');
            $t->string('audience', 20)->default('tous'); // tous | etudiant | enseignant
            $t->boolean('pinned')->default(false);
            $t->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('action', 30);
            $t->string('model', 60);
            $t->unsignedBigInteger('model_id')->nullable();
            $t->string('label')->nullable();
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'audit_logs', 'announcements', 'absences', 'timetable_slots', 'grade_sheets', 'grades'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
