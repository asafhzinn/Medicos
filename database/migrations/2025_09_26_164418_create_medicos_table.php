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
        Schema::create('medicos', function (Blueprint $table) {
            $table->id();
            $table->string('nome_completo', 100);
            $table->string('especialidade', 100);
            $table->string('crm', 20);
            $table->datetimes('data_nascimento');
            $table->string('cpf', 40);
            $table->string('email', 100);
            $table->string('telefone', 16);
             $table->string('horarios', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicos');
    }
};
