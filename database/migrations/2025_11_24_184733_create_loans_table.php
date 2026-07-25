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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stokvel_member_id')->constrained('stokvel_members')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->string('purpose');
            $table->date('loan_date');
            $table->enum('status', ['Active', 'Repaid', 'Defaulted'])->default('Active');
            $table->integer('repayment_percentage')->default(0); // 0-100
            $table->decimal('monthly_payment', 10, 2);
            $table->integer('duration_months')->nullable();
            $table->date('expected_completion_date')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('stokvel_member_id');
            $table->index('status');
            $table->index('loan_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
