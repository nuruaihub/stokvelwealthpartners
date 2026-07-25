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
        Schema::table('contributions', function (Blueprint $table) {
            $table->foreignId('stokvel_cycle_id')->nullable()->after('stokvel_member_id')->constrained('stokvel_cycles')->onDelete('set null');
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->foreignId('stokvel_cycle_id')->nullable()->after('stokvel_member_id')->constrained('stokvel_cycles')->onDelete('set null');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->foreignId('stokvel_cycle_id')->nullable()->after('stokvel_id')->constrained('stokvel_cycles')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contributions', function (Blueprint $table) {
            $table->dropForeign(['stokvel_cycle_id']);
            $table->dropColumn('stokvel_cycle_id');
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->dropForeign(['stokvel_cycle_id']);
            $table->dropColumn('stokvel_cycle_id');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['stokvel_cycle_id']);
            $table->dropColumn('stokvel_cycle_id');
        });
    }
};
