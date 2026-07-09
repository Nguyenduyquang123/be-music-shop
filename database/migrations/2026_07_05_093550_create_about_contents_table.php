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
        Schema::create('about_contents', function (Blueprint $table) {
                $table->id();

                $table->string('hero_title');
                $table->text('hero_subtitle')->nullable();

                $table->string('story_title');
                $table->longText('story_content');

                $table->string('founded_year')->nullable();
                $table->string('location')->nullable();

                $table->json('stats')->nullable();
                $table->json('features')->nullable();
                $table->json('team')->nullable();

                $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_contents');
    }
};
