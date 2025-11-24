<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->integer('prix');
            $table->string('localisation');
            $table->integer('surface')->nullable();
            $table->integer('pieces')->nullable();
            $table->enum('statut', ['a_vendre', 'a_louer', 'vendu', 'loue'])->default('a_vendre');
            $table->string('type');
            $table->json('images')->nullable();
            $table->string('proprietaire_nom')->nullable();
            $table->string('proprietaire_tel')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
