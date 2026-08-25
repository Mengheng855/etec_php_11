<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_product', function (Blueprint $table) {
            $table->id();
            $table->string('pro_name', 50);
            $table->integer('qty');
            $table->decimal('price', 10, 2);
            $table->foreignId('cate_id')->constrained('tbl_categories');
            $table->foreignId('brand_id')->constrained('tbl_brands');
            $table->text('description')->nullable();
            $table->foreignId('user_id')->constrained('tbl_users');
            $table->string('image', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_product');
    }
};