<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carro;

class CarrosController extends Controller
{
    public function index()
    {
        $carros = Carro::all();
        return view('carros.index', compact('carros'));
    }

    public function create()
    {
        return view('carros.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'modelo' => 'required|string|max:50',
            'marca'  => 'required|string|max:50',
            'placa'  => 'required|string|max:10|unique:carros,placa',
            'ano'    => 'required|integer|min:1950'
        ]);
        $validated['status'] = 'disponivel';

        Carro::create($validated);
        return redirect()->route('carros.index')->with('success', 'Carro criado com sucesso!');
    }

    public function edit(Carro $carro)
    {
        if ($carro->status === 'agendado') 
        {
            return redirect()->route('carros.index')->with('error', 'Não é possível editar um carro agendado.');
        }

        return view('carros.edit', compact('carro'));
    }

    public function update(Request $request, Carro $carro)
    {
        if ($carro->status === 'agendado') 
        {
            return redirect()->route('carros.index')->with('error', 'Não é possível editar um carro agendado.');
        }

        $validated = $request->validate([
            'modelo' => 'required|string|max:50',
            'marca'  => 'required|string|max:50',
            'placa'  => 'required|string|max:10|unique:carros,placa,' . $carro->id,
            'ano'    => 'required|integer|min:1950'
        ]);

        $carro->update($validated);
        return redirect()->route('carros.index')->with('success', 'Carro atualizado com sucesso!');
    }

    public function destroy(Carro $carro)
    {
        if ($carro->status === 'agendado') {
            return redirect()->route('carros.index')->with('error', 'Não é possível excluir um carro agendado.');
        }

        $carro->delete();
        return redirect()->route('carros.index')->with('success', 'Carro excluído com sucesso!');
    }
}