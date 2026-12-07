<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->bigIncrements('category_id');
                $table->string('category_name', 100)->unique();
            });
        }

        if (!Schema::hasTable('farmer_profiles')) {
            Schema::create('farmer_profiles', function (Blueprint $table) {
                $table->bigIncrements('farmer_profile_id');
                $table->unsignedBigInteger('user_id')->unique();
                $table->string('farm_name', 150);
                $table->string('farm_location', 255);
                $table->string('crop_type', 100);
                $table->timestamps();
                $table->foreign('user_id')->references('user_id')->on('users')->cascadeOnDelete();
            });
        }

        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->bigIncrements('product_id');
                $table->unsignedBigInteger('farmer_profile_id');
                $table->unsignedBigInteger('category_id');
                $table->string('product_name', 150);
                $table->text('description')->nullable();
                $table->decimal('price', 12, 2);
                $table->decimal('quantity', 12, 2);
                $table->string('unit', 30)->default('kg');
                $table->string('freshness', 50);
                $table->string('location', 150);
                $table->string('image_path', 255)->nullable();
                $table->enum('status', ['available', 'unavailable', 'blocked'])->default('available');
                $table->timestamps();
                $table->index(['category_id', 'location', 'status']);
                $table->foreign('farmer_profile_id')->references('farmer_profile_id')->on('farmer_profiles')->cascadeOnDelete();
                $table->foreign('category_id')->references('category_id')->on('categories');
            });
        }

        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->bigIncrements('order_id');
                $table->unsignedBigInteger('buyer_id');
                $table->decimal('total_price', 12, 2);
                $table->string('delivery_address', 255);
                $table->dateTime('order_date')->useCurrent();
                $table->enum('status', ['pending', 'confirmed', 'rejected', 'shipped', 'delivered', 'cancelled'])->default('pending');
                $table->timestamps();
                $table->index(['buyer_id', 'status']);
                $table->foreign('buyer_id')->references('user_id')->on('users');
            });
        }

        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->bigIncrements('order_item_id');
                $table->unsignedBigInteger('order_id');
                $table->unsignedBigInteger('product_id');
                $table->decimal('quantity', 12, 2);
                $table->decimal('unit_price', 12, 2);
                $table->decimal('subtotal', 12, 2);
                $table->foreign('order_id')->references('order_id')->on('orders')->cascadeOnDelete();
                $table->foreign('product_id')->references('product_id')->on('products');
            });
        }

        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->bigIncrements('payment_id');
                $table->unsignedBigInteger('order_id')->unique();
                $table->enum('method', ['cod', 'digital_payment']);
                $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
                $table->string('transaction_reference', 100)->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->foreign('order_id')->references('order_id')->on('orders')->cascadeOnDelete();
            });
        }

        if (!Schema::hasTable('messages')) {
            Schema::create('messages', function (Blueprint $table) {
                $table->bigIncrements('message_id');
                $table->unsignedBigInteger('sender_id');
                $table->unsignedBigInteger('receiver_id');
                $table->text('message_text');
                $table->boolean('is_read')->default(false);
                $table->timestamp('created_at')->useCurrent();
                $table->index(['sender_id', 'receiver_id', 'created_at']);
                $table->foreign('sender_id')->references('user_id')->on('users')->cascadeOnDelete();
                $table->foreign('receiver_id')->references('user_id')->on('users')->cascadeOnDelete();
            });
        }

        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->bigIncrements('notification_id');
                $table->unsignedBigInteger('user_id');
                $table->string('message', 255);
                $table->boolean('is_read')->default(false);
                $table->timestamp('created_at')->useCurrent();
                $table->foreign('user_id')->references('user_id')->on('users')->cascadeOnDelete();
            });
        }

        if (!Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $table) {
                $table->bigIncrements('review_id');
                $table->unsignedBigInteger('buyer_id');
                $table->unsignedBigInteger('seller_id');
                $table->unsignedBigInteger('product_id');
                $table->unsignedBigInteger('order_id');
                $table->unsignedTinyInteger('product_rating');
                $table->unsignedTinyInteger('seller_rating');
                $table->string('comment', 500)->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->unique(['buyer_id', 'order_id', 'product_id'], 'uq_review_order_product');
                $table->foreign('buyer_id')->references('user_id')->on('users');
                $table->foreign('seller_id')->references('user_id')->on('users');
                $table->foreign('product_id')->references('product_id')->on('products');
                $table->foreign('order_id')->references('order_id')->on('orders');
            });
        }

        if (!Schema::hasTable('complaints')) {
            Schema::create('complaints', function (Blueprint $table) {
                $table->bigIncrements('complaint_id');
                $table->unsignedBigInteger('user_id');
                $table->string('subject', 150);
                $table->text('description');
                $table->enum('status', ['open', 'in_review', 'resolved', 'rejected'])->default('open');
                $table->string('admin_note', 500)->nullable();
                $table->timestamps();
                $table->foreign('user_id')->references('user_id')->on('users')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
        Schema::dropIfExists('farmer_profiles');
        Schema::dropIfExists('categories');
    }
};
