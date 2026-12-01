<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('glossary_terms', function (Blueprint $table) {
            $table->id();
            $table->string('term')->unique();
            $table->string('slug')->unique();
            $table->text('definition');
            $table->json('synonyms');
            $table->timestamps();
        });

        Schema::create('fiche_glossary_term', function (Blueprint $table) {
            $table->foreignId('fiche_id')->constrained('fiches')->cascadeOnDelete();
            $table->foreignId('glossary_term_id')->constrained('glossary_terms')->cascadeOnDelete();
            $table->primary(['fiche_id', 'glossary_term_id']);
        });

        Schema::create('favorite_fiches', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fiche_id')->constrained('fiches')->cascadeOnDelete();
            $table->timestamps();
            $table->primary(['user_id', 'fiche_id']);
        });

        Schema::create('reading_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fiche_id')->constrained('fiches')->cascadeOnDelete();
            $table->unsignedInteger('views')->default(0);
            $table->dateTime('last_read_at');
            $table->timestamps();

            $table->unique(['user_id', 'fiche_id']);
            $table->index(['user_id', 'last_read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_histories');
        Schema::dropIfExists('favorite_fiches');
        Schema::dropIfExists('fiche_glossary_term');
        Schema::dropIfExists('glossary_terms');
    }
};
