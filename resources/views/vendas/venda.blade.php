@extends('layout.app')

@section('title', 'Vendas')

@section('content')
<h1 class="mb-4">Registrar Venda</h1>

<form action="{{ route('vendas.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Cliente</label>
        <select name="cliente_id" class="form-control" required>
            @foreach ($clientes as $cliente)
                <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Produto</label>
        <select name="produto_id" class="form-control" required>
            @foreach ($produtos as $produto)
                <option value="{{ $produto->id }}">
                    {{ $produto->nome }} — R$ {{ number_format($produto->preco, 2, ',', '.') }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Quantidade</label>
        <input type="number" name="quantidade" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Forma de Pagamento</label>
        <select name="forma_pagamento" class="form-control" required>
            <option value="Dinheiro">Dinheiro</option>
            <option value="Pix">Pix</option>
            <option value="Cartão Débito">Cartão Débito</option>
            <option value="Cartão Crédito">Cartão Crédito</option>
            <option value="Boleto">Boleto</option>
        </select>
    </div>

    <button class="btn btn-success">Finalizar Venda</button>
</form>

@endsection
