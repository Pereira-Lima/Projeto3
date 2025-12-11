@extends('layout.app')

@section('title', 'Orçamentos')

@section('content')
<h1 class="mb-4">Gerar Orçamento</h1>

<form action="{{ route('vendas.orcamento.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Cliente</label>
        <select name="cliente_id" class="form-control" required>
            <option value="">Selecione</option>
            @foreach ($clientes as $cliente)
                <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Produtos</label>
        <select name="produtos[]" class="form-control" multiple required>
            @foreach ($produtos as $produto)
                <option value="{{ $produto->id }}">
                    {{ $produto->nome }} — R$ {{ number_format($produto->preco, 2, ',', '.') }}
                </option>
            @endforeach
        </select>
        <small>Segure CTRL para selecionar vários produtos</small>
    </div>

    <div class="mb-3">
        <label>Validade do Orçamento (dias)</label>
        <input type="number" name="validade" class="form-control" required>
    </div>

    <button class="btn btn-success">Gerar Orçamento</button>
</form>
@endsection
