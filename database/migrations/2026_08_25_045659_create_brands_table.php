<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_brands', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name', 50);
            $table->foreignId('cate_id')->constrained('tbl_categories');
            $table->foreignId('user_id')->constrained('tbl_users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_brands');
    }
};