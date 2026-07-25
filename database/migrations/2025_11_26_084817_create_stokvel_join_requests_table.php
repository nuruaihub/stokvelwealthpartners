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
        Schema::create('stokvel_join_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stokvel_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->string('phone');
            $table->string('id_number');
            $table->text('address');
            $table->text('message')->nullable();
            $table->timestamps();

            // Ensure a user can only have one pending request per stokvel
            $table->unique(['stokvel_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stokvel_join_requests');
    }
};
