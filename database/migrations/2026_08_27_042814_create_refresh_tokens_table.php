<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('refresh_tokens', function (Blueprint $table) {
            $table->id();

            // Which user owns this token
            $table->foreignId('user_id')
                ->constrained('tbl_users')
                ->onDelete('cascade');

            // The refresh token
            $table->string('token', 255)->unique();

            // When token expires
            $table->timestamp('expires_at');

            // When token was revoked
            $table->timestamp('revoked_at')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('refresh_tokens');
    }
};