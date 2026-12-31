<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->boolean('is_admin')->default(false);
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->decimal('price', 10, 2);
            $t->integer('stock')->default(0); $t->string('image')->nullable(); $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->string('order_no')->unique(); $t->foreignId('user_id')->constrained();
            $t->decimal('total', 10, 2); $t->string('status')->default('pending');
            $t->string('method'); $t->string('phone')->nullable(); $t->string('address')->nullable(); $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained(); $t->foreignId('product_id')->constrained();
            $t->string('name'); $t->decimal('price', 10, 2); $t->integer('qty');
        });
    }
};
