<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Domaines de compétence d’un membre du comité (taxonomies de type « domaine »).
        Schema::create('committee_domains', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('taxonomy_id')->constrained('taxonomies')->cascadeOnDelete();
            $table->primary(['user_id', 'taxonomy_id']);
        });

        Schema::table('soumissions', function (Blueprint $table) {
            $table->foreignId('domain_taxonomy_id')->nullable()->after('target_fiche_id')
                ->constrained('taxonomies')->nullOnDelete();
        });

        Schema::table('fiches', function (Blueprint $table) {
            $table->timestamp('featured_at')->nullable()->after('reviewed_at');
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_name')->nullable();
            $table->string('action', 60);
            $table->string('subject_type', 60)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('subject_label')->nullable();
            $table->text('description')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['action', 'created_at']);
            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::table('fiches', fn (Blueprint $table) => $table->dropColumn('featured_at'));
        Schema::table('soumissions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('domain_taxonomy_id');
        });
        Schema::dropIfExists('committee_domains');
    }
};
