@extends('Layout.app')
@section('content')

<h4 class="mb-3">Agendar — {{ $carro->modelo }} ({{ $carro->placa }})</h4>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('agendamentos.store', $carro) }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nome do Cliente</label>
        <input type="text" name="nome_cliente" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Data de Retirada</label>
        <input type="date" name="data_retirada" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Data Prevista de Devolução</label>
        <input type="date" name="data_prevista_devolucao" class="form-control" required>
    </div>
    <a href="{{ route('carros.index') }}" class="btn btn-secondary">Voltar</a>
    <button type="submit" class="btn btn-primary">Confirmar</button>
</form>

@endsection