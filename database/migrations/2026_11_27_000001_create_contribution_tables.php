<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('soumissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('target_fiche_id')->nullable()->constrained('fiches')->nullOnDelete();
            $table->foreignId('published_fiche_id')->nullable()->constrained('fiches')->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 20);
            $table->string('title')->nullable();
            $table->json('content');
            $table->string('status', 24)->default('en_attente')->index();
            // dateTime plutôt que timestamp : MariaDB/MySQL refusent plusieurs timestamps NOT NULL sans défaut.
            $table->dateTime('privacy_confirmed_at');
            $table->dateTime('submitted_at');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'submitted_at']);
            $table->index(['author_id', 'status']);
        });

        Schema::create('soumission_commentaires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('soumission_id')->constrained('soumissions')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('decision', 24)->nullable();
            $table->text('body');
            $table->timestamps();

            $table->index(['soumission_id', 'created_at']);
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('soumission_commentaires');
        Schema::dropIfExists('soumissions');
    }
};
