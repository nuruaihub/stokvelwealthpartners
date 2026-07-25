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
        Schema::create('stokvels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('type', ['savings', 'lending', 'investment'])->default('savings');
            $table->string('invitation_code')->unique();
            $table->string('location');
            $table->decimal('contribution_amount', 10, 2);
            $table->enum('contribution_frequency', ['weekly', 'monthly', 'quarterly'])->default('monthly');
            $table->enum('meeting_day', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']);
            $table->time('meeting_time');
            $table->integer('expected_members')->default(1);
            $table->foreignId('creator_id')->constrained('users')->onDelete('cascade');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Indexes
            $table->index('invitation_code');
            $table->index('creator_id');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stokvels');
    }
};
