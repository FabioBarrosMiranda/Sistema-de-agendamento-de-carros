<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carro;
use App\Models\Agendamento;

class AgendamentoController extends Controller
{
    public function form(Carro $carro)
    {
        return view('agendamentos.create', compact('carro'));
    }

    public function store(Request $request, Carro $carro)
    {
        $request->validate
        ([
            'nome_cliente'           => 'required|string|max:100',
            'data_retirada'          => 'required|date',
            'data_prevista_devolucao'=> 'required|date|after_or_equal:data_retirada',
        ]);

        Agendamento::create
        ([
            'carro_id'               => $carro->id,
            'nome_cliente'           => $request->nome_cliente,
            'data_retirada'          => $request->data_retirada,
            'data_prevista_devolucao'=> $request->data_prevista_devolucao,
            'status'                 => 'ativo',
        ]);

        $carro->update(['status' => 'agendado']);

        return redirect()->route('carros.index')->with('success', 'Agendamento realizado!');
    }

    public function finalizar(Carro $carro)
    {
        Agendamento::where('carro_id', $carro->id)->where('status', 'ativo')->update(['status' => 'finalizado']);
        $carro->update(['status' => 'disponivel']);
        return redirect()->route('carros.index')->with('success', 'Agendamento finalizado!');
    }
}