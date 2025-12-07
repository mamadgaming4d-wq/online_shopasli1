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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->text('pic')->nullable();
            $table->string('title');
            $table->string('link');
            $table->string('SKU');
            $table->string('count');
            $table->string('weight');
            $table->string('material');
            $table->string('price');
            $table->string('discount_price')->nullable();
            $table->string('description')->nullable();
            $table->string('detail')->nullable();
            $table->string('status')->default('1');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
