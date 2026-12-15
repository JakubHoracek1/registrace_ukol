<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Tabulka akcí. Index (published, starts_at) zrychluje veřejný seznam. */
return new class extends Migration
{
    /** Vytvoření tabulky. */
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('location');
            $table->dateTime('starts_at');
            $table->unsignedInteger('capacity');
            $table->boolean('published')->default(false);
            $table->timestamps();

            $table->index(['published', 'starts_at']);
        });
    }

    /** Vrácení migrace. */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
