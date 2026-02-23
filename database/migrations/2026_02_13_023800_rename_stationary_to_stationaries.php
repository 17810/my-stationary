<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('stationary') && !Schema::hasTable('stationaries')) {
            Schema::rename('stationary', 'stationaries');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('stationaries') && !Schema::hasTable('stationary')) {
            Schema::rename('stationaries', 'stationary');
        }
    }
};
