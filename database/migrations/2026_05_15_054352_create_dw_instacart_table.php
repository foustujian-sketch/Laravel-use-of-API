<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dw_instacart', function (Blueprint $table) {
            $table->id();
            
            // 15 Kolom lengkap sesuai CSV kamu
            $table->string('order_id')->nullable();
            $table->string('product_id')->nullable();
            $table->string('add_to_cart_order')->nullable();
            $table->string('reordered')->nullable();
            $table->string('product_name')->nullable();
            $table->string('aisle_id')->nullable();
            $table->string('department_id')->nullable();
            $table->string('department')->nullable();
            $table->string('aisle')->nullable();
            $table->string('user_id')->nullable();
            $table->string('eval_set')->nullable();
            $table->string('order_number')->nullable();
            $table->string('order_dow')->nullable();
            $table->string('order_hour_of_day')->nullable();
            $table->string('days_since_prior_order')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dw_instacart');
    }
};