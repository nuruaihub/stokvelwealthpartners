<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('2026_07_25_110432_add_public_fields_to_stokvels_table');
    }

    public function down(): void
    {
    }
};
