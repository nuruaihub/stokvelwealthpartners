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
        Schema::create('meeting_attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stokvel_member_id')->constrained('stokvel_members')->onDelete('cascade');
            $table->string('meeting_name');
            $table->date('meeting_date');
            $table->boolean('attended')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('stokvel_member_id');
            $table->index('meeting_date');
            $table->index('attended');

            // Prevent duplicate attendance records
            $table->unique(['stokvel_member_id', 'meeting_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_attendance');
    }
};
