<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('last_name');
            $t->string('first_name');
            $t->string('middle_name')->nullable();
            $t->string('login')->unique();
            $t->string('email')->nullable()->unique();
            $t->string('phone')->nullable()->unique();
            $t->string('role')->default('user'); // admin | manager | user
            $t->string('password');
            $t->rememberToken();
            $t->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $t) {
            $t->string('email')->primary();
            $t->string('token');
            $t->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $t) {
            $t->string('id')->primary();
            $t->foreignId('user_id')->nullable()->index();
            $t->string('ip_address', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->longText('payload');
            $t->integer('last_activity')->index();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('category');
            $t->string('subcategory');
            $t->string('image');
            $t->string('name');
            $t->string('manufacturer');
            $t->text('description');
            $t->string('composition');
            $t->unsignedInteger('price');
            $t->timestamps();
        });

        Schema::create('stock_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('size');
            $t->unsignedInteger('quantity')->default(0);
            $t->unique(['product_id', 'size']);
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->date('ordered_at');
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('customer_name');
            $t->timestamps();
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('stock_item_id')->constrained()->restrictOnDelete();
            $t->unsignedInteger('quantity');
            $t->unsignedInteger('price');
        });
    }

    public function down(): void
    {
        foreach (['order_items', 'orders', 'stock_items', 'products', 'sessions', 'password_reset_tokens', 'users'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
