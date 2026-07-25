<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stokvels', function (Blueprint $table) {
            $table->string('random_id', 32)->nullable()->unique()->after('id');
            $table->string('slug')->nullable()->unique()->after('name');
        });

        // Populate existing stokvels with random_id and slug
        $stokvels = \DB::table('stokvels')->get();
        foreach ($stokvels as $stokvel) {
            $randomId = 'stk_' . Str::lower(Str::random(12));
            $slug = Str::slug($stokvel->name) . '-' . Str::random(5);
            \DB::table('stokvels')->where('id', $stokvel->id)->update([
                'random_id' => $randomId,
                'slug' => $slug,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stokvels', function (Blueprint $table) {
            $table->dropColumn(['random_id', 'slug']);
        });
    }
};
