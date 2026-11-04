<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkm', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedTinyInteger('industry');      // lihat config/nadi.php
            $table->unsignedTinyInteger('age_bracket');   // 1, 2, 3
            $table->foreignId('owner_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('factors', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->string('name');
            $table->text('description');
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->string('code', 8)->primary();          // OH1 ... OH35
            $table->unsignedTinyInteger('factor_id');
            $table->foreign('factor_id')->references('id')->on('factors');
            $table->string('text');
            $table->enum('target_role', ['owner', 'employee', 'both']);
            $table->unsignedTinyInteger('scale');           // 3 (OH1-OH6) atau 5
            $table->string('option_set', 16);               // yesno | capital | likert
            $table->unsignedSmallInteger('position');
            $table->index(['target_role', 'factor_id']);
        });

        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umkm_id')->constrained('umkm')->cascadeOnDelete();
            $table->enum('status', ['berjalan', 'selesai'])->default('berjalan');
            $table->boolean('owner_done')->default(false);
            for ($i = 1; $i <= 6; $i++) {
                $table->decimal("score_f{$i}", 4, 2)->nullable();
            }
            $table->decimal('total_score', 4, 2)->nullable();
            $table->enum('band', ['kurang', 'cukup', 'baik'])->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
            $table->index(['umkm_id', 'status']);
        });

        Schema::create('responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained('assessments')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('question_code', 8);
            $table->foreign('question_code')->references('code')->on('questions');
            $table->unsignedTinyInteger('value');           // nilai mentah: 1-3 atau 1-5
            $table->timestamps();
            $table->unique(['assessment_id', 'user_id', 'question_code']);
        });

        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('factor_id');
            $table->foreign('factor_id')->references('id')->on('factors');
            $table->enum('band', ['kurang', 'cukup', 'baik']);
            $table->string('headline');
            $table->text('insight');
            $table->json('actions');                        // daftar langkah konkret
            $table->unique(['factor_id', 'band']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendations');
        Schema::dropIfExists('responses');
        Schema::dropIfExists('assessments');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('factors');
        Schema::dropIfExists('umkm');
    }
};
