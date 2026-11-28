<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('filiere');
            $table->string('ecole');
            $table->string('niveau');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->string('cne')->nullable();
            $table->string('tel')->nullable();
            $table->string('email')->nullable();
            $table->string('massar')->nullable();
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->text('adresse')->nullable();
            $table->string('cv')->nullable();
            $table->enum('status', ['en attente', 'accepté', 'refusé'])->default('en attente');
            $table->integer('show')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
