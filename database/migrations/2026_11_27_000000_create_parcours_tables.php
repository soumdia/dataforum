<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parcours', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('problem_type', 32)->unique();
            $table->string('title');
            $table->text('summary');
            $table->json('models');
            $table->json('metrics');
            $table->timestamps();
        });

        Schema::create('parcours_etapes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parcours_id')->constrained('parcours')->cascadeOnDelete();
            $table->foreignId('fiche_id')->nullable()->constrained('fiches')->nullOnDelete();
            $table->unsignedSmallInteger('position');
            $table->string('title');
            $table->text('description');
            $table->timestamps();

            $table->unique(['parcours_id', 'position']);
        });

        Schema::create('parcours_progressions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parcours_id')->constrained('parcours')->cascadeOnDelete();
            $table->json('answers');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'parcours_id']);
        });

        Schema::create('parcours_progression_etape', function (Blueprint $table) {
            $table->foreignId('parcours_progression_id')->constrained('parcours_progressions')->cascadeOnDelete();
            $table->foreignId('parcours_etape_id')->constrained('parcours_etapes')->cascadeOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->primary(['parcours_progression_id', 'parcours_etape_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parcours_progression_etape');
        Schema::dropIfExists('parcours_progressions');
        Schema::dropIfExists('parcours_etapes');
        Schema::dropIfExists('parcours');
    }
};
