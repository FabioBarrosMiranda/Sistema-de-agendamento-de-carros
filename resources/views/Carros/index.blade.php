@extends('Layout.app')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Lista de Carros</h4>
    <div>
        <a href="{{ route('carros.create') }}" class="btn btn-primary">Novo Carro</a>
        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-secondary">Sair</button>
        </form>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Modelo</th>
            <th>Marca</th>
            <th>Placa</th>
            <th>Ano</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($carros as $carro)
        <tr>
            <td>{{ $carro->modelo }}</td>
            <td>{{ $carro->marca }}</td>
            <td>{{ $carro->placa }}</td>
            <td>{{ $carro->ano }}</td>
            <td>
                <span class="badge {{ $carro->status === 'disponivel' ? 'bg-success' : 'bg-warning text-dark' }}">
                    {{ ucfirst($carro->status) }}
                </span>
            </td>
            <td>
                @if($carro->status === 'disponivel')
                    <a href="{{ route('agendamentos.create', $carro) }}" class="btn btn-sm btn-success">Agendar</a>
                    <a href="{{ route('carros.edit', $carro) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form method="POST" action="{{ route('carros.destroy', $carro) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Confirma exclusão?')">Excluir</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('agendamentos.finalizar', $carro) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-secondary">Finalizar Agendamento</button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection