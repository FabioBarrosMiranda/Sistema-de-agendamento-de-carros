@extends('Layout.app')
@section('content')

<h4 class="mb-3">Novo Carro</h4>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('carros.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Modelo</label>
        <input type="text" name="modelo" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Marca</label>
        <input type="text" name="marca" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Placa</label>
        <input type="text" name="placa" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Ano</label>
        <input type="number" name="ano" class="form-control" required>
    </div>
    <a href="{{ route('carros.index') }}" class="btn btn-secondary">Voltar</a>
    <button type="submit" class="btn btn-primary">Salvar</button>
</form>

@endsection