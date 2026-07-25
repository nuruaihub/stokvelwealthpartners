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
        Schema::create('contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stokvel_member_id')->constrained('stokvel_members')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->date('contribution_date');
            $table->enum('status', ['Paid', 'Pending', 'Late'])->default('Pending');
            $table->string('month_year'); // Format: "Jan 2024"
            $table->text('notes')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('stokvel_member_id');
            $table->index('contribution_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contributions');
    }
};
