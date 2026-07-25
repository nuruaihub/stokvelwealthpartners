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
        Schema::table('stokvel_members', function (Blueprint $table) {
            $table->string('member_id')->unique()->nullable()->after('id');
            $table->string('full_name')->nullable()->after('member_id');
            $table->string('id_number', 13)->nullable()->after('full_name');
            $table->string('phone')->nullable()->after('id_number');
            $table->string('email')->nullable()->after('phone');
            $table->text('address')->nullable()->after('email');
            $table->enum('member_role', ['Member', 'Chairperson', 'Treasurer', 'Secretary'])->default('Member')->after('role');
            $table->decimal('monthly_contribution', 10, 2)->default(0)->after('member_role');
            $table->string('emergency_contact_name')->nullable()->after('monthly_contribution');
            $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_name');
            $table->string('profile_photo_url')->nullable()->after('emergency_contact_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stokvel_members', function (Blueprint $table) {
            $table->dropColumn([
                'member_id',
                'full_name',
                'id_number',
                'phone',
                'email',
                'address',
                'member_role',
                'monthly_contribution',
                'emergency_contact_name',
                'emergency_contact_phone',
                'profile_photo_url',
            ]);
        });
    }
};
