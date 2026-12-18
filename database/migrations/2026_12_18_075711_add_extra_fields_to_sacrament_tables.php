<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // CONFIRMATIONS
        Schema::table('confirmations', function (Blueprint $table) {
            if (!Schema::hasColumn('confirmations', 'place_of_baptism')) {
                $table->string('place_of_baptism')->nullable()->after('last_name');
            }
            if (!Schema::hasColumn('confirmations', 'parish_name')) {
                $table->string('parish_name')->nullable()->after('place_of_baptism');
            }
            if (!Schema::hasColumn('confirmations', 'godfather_name')) {
                $table->string('godfather_name')->nullable()->after('sponsors');
            }
            if (!Schema::hasColumn('confirmations', 'godfather_residence')) {
                $table->string('godfather_residence')->nullable()->after('godfather_name');
            }
            if (!Schema::hasColumn('confirmations', 'godmother_name')) {
                $table->string('godmother_name')->nullable()->after('godfather_residence');
            }
            if (!Schema::hasColumn('confirmations', 'godmother_residence')) {
                $table->string('godmother_residence')->nullable()->after('godmother_name');
            }
            if (!Schema::hasColumn('confirmations', 'remarks')) {
                $table->text('remarks')->nullable()->after('minister_name');
            }
        });

        // WEDDINGS
        Schema::table('weddings', function (Blueprint $table) {
            if (!Schema::hasColumn('weddings', 'groom_birthplace')) {
                $table->string('groom_birthplace')->nullable()->after('groom_name');
            }
            if (!Schema::hasColumn('weddings', 'bride_birthplace')) {
                $table->string('bride_birthplace')->nullable()->after('bride_name');
            }
            if (!Schema::hasColumn('weddings', 'witness1_name')) {
                $table->string('witness1_name')->nullable()->after('bride_parents');
            }
            if (!Schema::hasColumn('weddings', 'witness1_residence')) {
                $table->string('witness1_residence')->nullable()->after('witness1_name');
            }
            if (!Schema::hasColumn('weddings', 'witness2_name')) {
                $table->string('witness2_name')->nullable()->after('witness1_residence');
            }
            if (!Schema::hasColumn('weddings', 'witness2_residence')) {
                $table->string('witness2_residence')->nullable()->after('witness2_name');
            }
            if (!Schema::hasColumn('weddings', 'remarks')) {
                $table->text('remarks')->nullable()->after('witness2_residence');
            }
        });
    }

    public function down(): void
    {
        Schema::table('confirmations', function (Blueprint $table) {
            $table->dropColumn([
                'place_of_baptism', 'parish_name',
                'godfather_name', 'godfather_residence',
                'godmother_name', 'godmother_residence',
                'remarks',
            ]);
        });

        Schema::table('weddings', function (Blueprint $table) {
            $table->dropColumn([
                'groom_birthplace', 'bride_birthplace',
                'witness1_name', 'witness1_residence',
                'witness2_name', 'witness2_residence',
                'remarks',
            ]);
        });
    }
};