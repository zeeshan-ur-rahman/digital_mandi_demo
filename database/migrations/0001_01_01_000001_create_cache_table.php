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
        // Laravel uses the local file cache. Extra cache database tables are not needed.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No database tables were created by this migration.
    }
};
