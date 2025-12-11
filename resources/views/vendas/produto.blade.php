@extends('layout.app')

@section('title', 'Cadastro de Produto')

@section('content')
<h1 class="mb-4">Cadastrar Produto</h1>

<form action="{{ route('vendas.produto.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nome do Produto</label>
        <input type="text" name="nome" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Preço</label>
        <input type="number" step="0.01" name="preco" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Estoque</label>
        <input type="number" name="estoque" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Descrição</label>
        <textarea name="descricao" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Salvar Produto</button>
</form>
@endsection
