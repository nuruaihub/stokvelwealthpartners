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
        Schema::table('stokvels', function (Blueprint $table) {
            // public_status: 'none' (for private stokvels), 'pending_approval', 'approved', 'rejected'
            $table->string('public_status')->default('none')->after('is_public');
            $table->text('public_rejection_reason')->nullable()->after('public_status');
        });

        // Set existing public stokvels to 'approved' for backwards compatibility
        \DB::table('stokvels')->where('is_public', true)->update(['public_status' => 'approved']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stokvels', function (Blueprint $table) {
            $table->dropColumn(['public_status', 'public_rejection_reason']);
        });
    }
};
