<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgendamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hb20  = DB::table('carros')->where('placa', 'DEF4E56')->first()->id;
        $mobi  = DB::table('carros')->where('placa', 'JKL2G34')->first()->id;

        DB::table('agendamentos')->insert
        ([
            [
                'carro_id'                => $hb20,
                'nome_cliente'            => 'Cliente Inicial 1',
                'data_retirada'           => '2025-01-10',
                'data_prevista_devolucao' => '2025-01-15',
                'status'                  => 'ativo',
                'data_agendamento'        => now(),
                'created_at'              => now(),
                'updated_at'              => now(),
            ],

            [
                'carro_id'                => $mobi,
                'nome_cliente'            => 'Cliente Inicial 2',
                'data_retirada'           => '2025-01-12',
                'data_prevista_devolucao' => '2025-01-20',
                'status'                  => 'ativo',
                'data_agendamento'        => now(),
                'created_at'              => now(),
                'updated_at'              => now(),
            ],
        ]);
    }
}
