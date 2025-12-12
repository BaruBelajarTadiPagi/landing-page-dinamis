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
        Schema::create('setting', function (Blueprint $table) {
            $table->id();
            $table->string('linkedin')->nullable();
            $table->string('facebook')->nullable();
            $table->string('phone')->nullable();
            $table->string('instagram')->nullable();

            $table->string('address1')->nullable();
            $table->string('address2')->nullable();

            $table->string('email1')->nullable();
            $table->string('email2')->nullable();

            $table->string('phone_admin1')->nullable();
            $table->string('phone_admin2')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setting');
    }
};
