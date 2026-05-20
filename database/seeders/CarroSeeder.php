<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('carros')->insert
        ([
            ['modelo' => 'Onix LT',       'marca' => 'Chevrolet', 'placa' => 'ABC1D23', 'ano' => 2022, 'status' => 'disponivel'],
            ['modelo' => 'HB20 Comfort',  'marca' => 'Hyundai',   'placa' => 'DEF4E56', 'ano' => 2021, 'status' => 'agendado'],
            ['modelo' => 'Renegade Sport','marca' => 'Jeep',       'placa' => 'GHI7F89', 'ano' => 2023, 'status' => 'disponivel'],
            ['modelo' => 'Mobi Like',     'marca' => 'Fiat',       'placa' => 'JKL2G34', 'ano' => 2020, 'status' => 'agendado'],
            ['modelo' => 'Corolla XEi',   'marca' => 'Toyota',     'placa' => 'MNO9H87', 'ano' => 2022, 'status' => 'disponivel'],
        ]);
    }
}
