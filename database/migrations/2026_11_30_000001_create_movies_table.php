<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('director');
            $table->text('writers');
            $table->text('stars');
            $table->text('poster');
            $table->date('release_date')->nullable();
            $table->unsignedInteger('duration')->default(0); // minutes
            $table->text('url_720')->nullable();
            $table->text('url_1080')->nullable();
            $table->timestamps();
            $table->index('release_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
