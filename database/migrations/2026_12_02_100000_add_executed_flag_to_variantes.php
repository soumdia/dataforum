<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('variantes', function (Blueprint $table) {
            // false : code rédigé mais pas encore exécuté par Data Forum (affiché « à tester »).
            $table->boolean('executed')->default(true)->after('figure_alt');
        });

        Schema::table('fiches', function (Blueprint $table) {
            // true si tout le code de la fiche a été exécuté et sa sortie vérifiée.
            $table->boolean('code_executed')->default(true)->after('visualization');
        });
    }

    public function down(): void
    {
        Schema::table('variantes', function (Blueprint $table) {
            $table->dropColumn('executed');
        });
        Schema::table('fiches', function (Blueprint $table) {
            $table->dropColumn('code_executed');
        });
    }
};
