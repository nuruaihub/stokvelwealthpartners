<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE notifications MODIFY COLUMN type ENUM('event', 'loan', 'contribution', 'announcement', 'resource', 'rsvp', 'general', 'activity') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original enum list, mapping 'activity' to 'general' first to avoid data loss
        DB::statement("UPDATE notifications SET type = 'general' WHERE type = 'activity'");
        DB::statement("ALTER TABLE notifications MODIFY COLUMN type ENUM('event', 'loan', 'contribution', 'announcement', 'resource', 'rsvp', 'general') NOT NULL");
    }
};
