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
        if (!Schema::hasColumn('users', 'random_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('random_id')->nullable()->unique()->after('id');
            });
        }

        // Backfill existing users
        $users = \App\Models\User::all();
        foreach ($users as $user) {
            $user->update([
                'random_id' => 'user_' . \Illuminate\Support\Str::random(10),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('random_id');
        });
    }
};
