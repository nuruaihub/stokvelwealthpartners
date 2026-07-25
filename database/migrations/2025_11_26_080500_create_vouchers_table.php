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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stokvel_id')->constrained('stokvels')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->string('title');
            $table->text('description');
            $table->integer('points_required');
            $table->decimal('value', 10, 2);
            $table->string('image_url')->nullable();
            $table->enum('category', ['Grocery', 'Electricity', 'Airtime', 'Fuel', 'Shopping', 'Other'])->default('Other');
            $table->integer('stock_quantity')->nullable();
            $table->boolean('is_active')->default(true);
            $table->date('expiry_date')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('stokvel_id');
            $table->index('is_active');
            $table->index('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
