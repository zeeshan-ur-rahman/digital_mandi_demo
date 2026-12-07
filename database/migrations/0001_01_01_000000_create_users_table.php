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
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->bigIncrements('user_id');
                $table->string('full_name', 100);
                $table->string('email', 150)->unique();
                $table->string('password_hash');
                $table->string('mobile', 20);
                $table->string('address', 255);
                $table->string('city', 100);
                $table->string('province', 100);
                $table->enum('role', ['farmer', 'buyer', 'admin']);
                $table->enum('account_status', ['pending', 'active', 'suspended', 'blocked'])->default('active');
                $table->string('profile_image', 255)->nullable();
                $table->timestamps();
            });
        }

        // Local recovery verifies the account's registered email and mobile number;
        // no external email service or additional table is required.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
