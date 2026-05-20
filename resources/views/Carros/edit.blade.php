@extends('Layout.app')
@section('content')

<h4 class="mb-3">Editar Carro</h4>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('carros.update', $carro) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Modelo</label>
        <input type="text" name="modelo" class="form-control" value="{{ $carro->modelo }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Marca</label>
        <input type="text" name="marca" class="form-control" value="{{ $carro->marca }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Placa</label>
        <input type="text" name="placa" class="form-control" value="{{ $carro->placa }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Ano</label>
        <input type="number" name="ano" class="form-control" value="{{ $carro->ano }}" required>
    </div>
    <a href="{{ route('carros.index') }}" class="btn btn-secondary">Voltar</a>
    <button type="submit" class="btn btn-primary">Atualizar</button>
</form>

@endsection