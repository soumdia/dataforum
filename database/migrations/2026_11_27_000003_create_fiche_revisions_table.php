<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fiche_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fiche_id')->constrained('fiches')->cascadeOnDelete();
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reviewer_name');
            $table->string('decision', 32);
            $table->text('reason');
            $table->json('content_snapshot');
            $table->json('checklist')->nullable();
            $table->dateTime('reviewed_at');
            $table->timestamps();

            $table->index(['fiche_id', 'reviewed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fiche_revisions');
    }
};
