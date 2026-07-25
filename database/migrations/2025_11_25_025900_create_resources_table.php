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
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stokvel_id')->constrained('stokvels')->onDelete('cascade');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('category', ['Legal', 'Forms', 'Minutes', 'Policy', 'Financial', 'Other'])->default('Other');
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type', 10);
            $table->bigInteger('file_size'); // in bytes
            $table->string('mime_type');
            $table->integer('downloads_count')->default(0);
            $table->timestamps();

            // Indexes
            $table->index('stokvel_id');
            $table->index('uploaded_by');
            $table->index('category');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resources');
    }
};
