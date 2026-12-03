<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('variantes', function (Blueprint $table) {
            // Graphique réellement produit par le code (fichier dans public/figures/fiches).
            $table->string('figure_path')->nullable()->after('sample_output');
            $table->text('figure_alt')->nullable()->after('figure_path');
        });

        Schema::create('projets', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('summary', 400);
            $table->text('context');
            $table->text('objective');
            $table->string('dataset');
            $table->string('problem_type', 40);
            $table->string('level', 20);
            $table->unsignedSmallInteger('duration_minutes')->nullable();
            $table->json('skills')->nullable();
            $table->text('conclusion');
            $table->json('next_steps')->nullable();
            $table->json('tested_versions')->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('projet_etapes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('projet_id')->constrained('projets')->cascadeOnDelete();
            $table->unsignedSmallInteger('position');
            $table->string('title');
            $table->text('goal');
            $table->text('interpretation');
            $table->text('python_code');
            $table->text('python_output')->nullable();
            $table->string('python_figure')->nullable();
            $table->text('r_code');
            $table->text('r_output')->nullable();
            $table->string('r_figure')->nullable();
            $table->text('figure_alt')->nullable();
            $table->json('fiche_slugs')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projet_etapes');
        Schema::dropIfExists('projets');
        Schema::table('variantes', function (Blueprint $table) {
            $table->dropColumn(['figure_path', 'figure_alt']);
        });
    }
};
