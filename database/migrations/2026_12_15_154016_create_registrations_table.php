<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Tabulka registrací. Unikátní dvojice (event_id, email) = jeden e-mail jen jednou na akci. */
return new class extends Migration
{
    /** Vytvoření tabulky. */
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->dateTime('registered_at');
            $table->timestamps();

            $table->unique(['event_id', 'email']);
        });
    }

    /** Vrácení migrace. */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
