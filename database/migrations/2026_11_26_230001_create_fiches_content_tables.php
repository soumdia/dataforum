<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taxonomies', function (Blueprint $table) {
            $table->id();
            $table->string('type', 32);
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();

            $table->index(['type', 'name']);
        });

        Schema::create('fiches', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('summary');
            $table->longText('principle');
            $table->json('when_to_use');
            $table->json('when_to_avoid');
            $table->longText('result_reading');
            $table->text('report_sentence')->nullable();
            $table->json('common_errors');
            $table->string('level', 20)->default('debutant');
            $table->string('status', 24)->default('brouillon')->index();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('program_part', 120)->nullable();
            $table->string('visualization', 40)->nullable();
            $table->timestamps();
        });

        Schema::create('fiche_taxonomy', function (Blueprint $table) {
            $table->foreignId('fiche_id')->constrained('fiches')->cascadeOnDelete();
            $table->foreignId('taxonomy_id')->constrained('taxonomies')->cascadeOnDelete();
            $table->primary(['fiche_id', 'taxonomy_id']);
        });

        Schema::create('variantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fiche_id')->constrained('fiches')->cascadeOnDelete();
            $table->string('slug');
            $table->string('language', 12);
            $table->json('libraries');
            $table->longText('code');
            $table->text('sample_output')->nullable();
            $table->json('target_versions')->nullable();
            $table->json('tested_versions')->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();

            $table->unique(['fiche_id', 'slug']);
            $table->index(['fiche_id', 'language']);
        });

        Schema::create('explications_blocs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('variante_id')->constrained('variantes')->cascadeOnDelete();
            $table->string('title');
            $table->text('explanation');
            $table->unsignedSmallInteger('line_start');
            $table->unsignedSmallInteger('line_end');
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();

            $table->unique(['variante_id', 'position']);
        });

        Schema::create('parametres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('variante_id')->constrained('variantes')->cascadeOnDelete();
            $table->string('name');
            $table->text('role');
            $table->text('effect_if_increased');
            $table->string('starting_value')->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();

            $table->unique(['variante_id', 'name']);
        });

        Schema::create('liens_fiches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fiche_id')->constrained('fiches')->cascadeOnDelete();
            $table->foreignId('related_fiche_id')->constrained('fiches')->cascadeOnDelete();
            $table->string('type', 20);
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();

            $table->unique(['fiche_id', 'related_fiche_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('liens_fiches');
        Schema::dropIfExists('parametres');
        Schema::dropIfExists('explications_blocs');
        Schema::dropIfExists('variantes');
        Schema::dropIfExists('fiche_taxonomy');
        Schema::dropIfExists('fiches');
        Schema::dropIfExists('taxonomies');
    }
};
