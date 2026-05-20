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
        Schema::create('agendamentos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('carro_id');
            $table->string('nome_cliente');
            $table->date('data_retirada');
            $table->date('data_prevista_devolucao');
            $table->enum('status', ['ativo', 'finalizado'])->default('ativo');
            $table->timestamp('data_agendamento')->useCurrent();
            $table->timestamps();

            $table->foreign('carro_id')->references('id')->on('carros');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendamentos');
    }
};
