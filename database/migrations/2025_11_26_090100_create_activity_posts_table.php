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
        Schema::create('activity_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stokvel_id')->constrained('stokvels')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('category', ['Clothing', 'Food', 'Books', 'Stationery', 'Equipment', 'Furniture', 'Electronics', 'Other'])->default('Other');
            $table->decimal('amount', 10, 2)->nullable();
            $table->date('purchase_date')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('stokvel_id');
            $table->index('user_id');
            $table->index('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_posts');
    }
};
