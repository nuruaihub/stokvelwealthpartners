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
        Schema::create('stokvel_cycle_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stokvel_cycle_id')->constrained('stokvel_cycles')->onDelete('cascade');
            $table->foreignId('stokvel_member_id')->constrained('stokvel_members')->onDelete('cascade');
            $table->enum('status', ['active', 'rolled_over', 'opted_out'])->default('active');
            $table->timestamp('joined_cycle_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stokvel_cycle_members');
    }
};
