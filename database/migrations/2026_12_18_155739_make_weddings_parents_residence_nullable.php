<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('weddings', function (Blueprint $table) {
            if (Schema::hasColumn('weddings', 'groom_parents_residence')) {
                $table->string('groom_parents_residence')->nullable()->change();
            }
            if (Schema::hasColumn('weddings', 'bride_parents_residence')) {
                $table->string('bride_parents_residence')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('weddings', function (Blueprint $table) {
            // Optional: revert to NOT NULL kung gusto
            // $table->string('groom_parents_residence')->nullable(false)->change();
            // $table->string('bride_parents_residence')->nullable(false)->change();
        });
    }
};