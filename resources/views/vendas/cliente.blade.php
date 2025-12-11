@extends('layout.app')

@section('title', 'Cadastro de Cliente')

@section('content')
<h1 class="mb-4">Cadastrar Cliente</h1>

<form action="{{ route('vendas.cliente.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="mb-3">
        <label>Telefone</label>
        <input type="text" name="telefone" class="form-control">
    </div>

    <div class="mb-3">
        <label>Endereço</label>
        <input type="text" name="endereco" class="form-control">
    </div>

    <button class="btn btn-success">Salvar Cliente</button>
</form>
@endsection
