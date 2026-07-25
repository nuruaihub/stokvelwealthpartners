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
            $table->boolean('is_public')->default(false)->after('is_active');
            $table->string('category')->nullable()->after('is_public'); // Investment, Property, Grocery, Savings, Rotational, Social, Burial
            $table->json('prerequisites')->nullable()->after('category'); // Array of required doc types: id_number, proof_of_residence, proof_of_employment, bank_statement, motivation
            $table->json('prerequisite_custom_fields')->nullable()->after('prerequisites'); // Array of custom questions/prompts
            $table->text('public_rules')->nullable()->after('prerequisite_custom_fields');
            $table->string('logo_path')->nullable()->after('public_rules');
            $table->string('cover_image_path')->nullable()->after('logo_path');
        });

        Schema::table('stokvel_join_requests', function (Blueprint $table) {
            $table->json('submitted_documents')->nullable()->after('message');
            $table->text('motivation')->nullable()->after('submitted_documents');
        });

        Schema::create('join_request_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stokvel_join_request_id')->constrained('stokvel_join_requests')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('vote', ['approve', 'reject']);
            $table->timestamps();

            $table->unique(['stokvel_join_request_id', 'user_id']);
        });

        Schema::create('join_request_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stokvel_join_request_id')->constrained('stokvel_join_requests')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('comment');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('join_request_comments');
        Schema::dropIfExists('join_request_votes');

        Schema::table('stokvel_join_requests', function (Blueprint $table) {
            $table->dropColumn(['submitted_documents', 'motivation']);
        });

        Schema::table('stokvels', function (Blueprint $table) {
            $table->dropColumn([
                'is_public',
                'category',
                'prerequisites',
                'prerequisite_custom_fields',
                'public_rules',
                'logo_path',
                'cover_image_path'
            ]);
        });
    }
};
