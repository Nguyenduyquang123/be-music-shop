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
       Schema::create('contact_contents', function (Blueprint $table) {
        $table->id();

        $table->string('address');
        $table->string('phone');
        $table->string('email');

        $table->string('working_hours')->nullable();

        $table->string('zalo_link')->nullable();
        $table->string('facebook_link')->nullable();
        $table->string('youtube_link')->nullable();

        $table->longText('map_embed')->nullable();

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_contents');
    }
};
