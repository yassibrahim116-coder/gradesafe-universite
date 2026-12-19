<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->string('phone', 40)->nullable();
            $t->string('role', 20)->default('etudiant');
            $t->string('status', 20)->default('actif'); // actif | en_attente | suspendu
            $t->timestamp('email_verified_at')->nullable();
            $t->string('password');
            $t->rememberToken();
            $t->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $t) {
            $t->string('email')->primary();
            $t->string('token');
            $t->timestamp('created_at')->nullable();
        });

        Schema::create('departments', function (Blueprint $t) {
            $t->id();
            $t->string('code', 20)->unique();
            $t->string('name');
            $t->text('description')->nullable();
            $t->unsignedBigInteger('head_id')->nullable(); // enseignant responsable
            $t->timestamps();
        });

        Schema::create('filieres', function (Blueprint $t) {
            $t->id();
            $t->foreignId('department_id')->constrained()->restrictOnDelete();
            $t->string('code', 20)->unique();
            $t->string('name');
            $t->string('cycle', 20)->default('Licence');
            $t->unsignedSmallInteger('capacity')->default(100);
            $t->text('description')->nullable();
            $t->string('status', 20)->default('actif');
            $t->timestamps();
        });

        Schema::create('teachers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $t->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $t->string('matricule', 30)->unique();
            $t->string('title', 10)->default('M.');
            $t->string('first_name', 100);
            $t->string('last_name', 100);
            $t->string('email')->nullable();
            $t->string('phone', 40)->nullable();
            $t->string('speciality')->nullable();
            $t->string('status', 20)->default('actif');
            $t->timestamps();
        });

        Schema::create('modules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('filiere_id')->constrained()->restrictOnDelete();
            $t->foreignId('teacher_id')->nullable()->constrained()->nullOnDelete();
            $t->string('code', 30)->unique();
            $t->string('name');
            $t->string('semester', 4);
            $t->unsignedTinyInteger('credits')->default(6);
            $t->string('status', 20)->default('actif'); // actif | en_attente | archive
            $t->text('description')->nullable();
            $t->timestamps();
        });

        Schema::create('matieres', function (Blueprint $t) {
            $t->id();
            $t->foreignId('module_id')->constrained()->restrictOnDelete();
            $t->foreignId('teacher_id')->nullable()->constrained()->nullOnDelete();
            $t->string('code', 40)->unique();
            $t->string('name');
            $t->decimal('coefficient', 4, 2)->default(1);
            $t->unsignedSmallInteger('hours_cm')->default(0);
            $t->unsignedSmallInteger('hours_td')->default(0);
            $t->unsignedSmallInteger('hours_tp')->default(0);
            $t->timestamps();
        });

        Schema::create('students', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $t->foreignId('filiere_id')->constrained()->restrictOnDelete();
            $t->string('matricule', 30)->unique();
            $t->string('first_name', 100);
            $t->string('last_name', 100);
            $t->string('gender', 1)->nullable();
            $t->date('birth_date')->nullable();
            $t->string('birth_place')->nullable();
            $t->string('nationality', 60)->nullable();
            $t->string('email')->nullable()->unique();
            $t->string('phone', 40)->nullable();
            $t->string('address')->nullable();
            $t->string('photo')->nullable();
            $t->string('level', 4)->default('L1');
            $t->string('academic_year', 9);
            $t->string('status', 20)->default('actif'); // actif | inactif | diplome
            $t->string('verification_token', 40)->unique();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['students', 'matieres', 'modules', 'teachers', 'filieres', 'departments', 'password_reset_tokens', 'users'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
