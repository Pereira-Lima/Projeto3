@extends('layout.app')

@section('title', 'Módulo de Vendas')

@section('content')
<h1 class="mb-4">Painel de Vendas</h1>

<div class="list-group">

    <a href="{{ route('vendas.orcamento') }}" class="list-group-item list-group-item-action">
        📄 Orçamentos
    </a>

    <a href="{{ route('vendas.venda') }}" class="list-group-item list-group-item-action">
        🛒 Vendas
    </a>

    <a href="{{ route('vendas.conta_receber') }}" class="list-group-item list-group-item-action">
        💰 Contas a Receber
    </a>

    <a href="{{ route('vendas.cliente') }}" class="list-group-item list-group-item-action">
        👤 Clientes
    </a>

    <a href="{{ route('vendas.produto') }}" class="list-group-item list-group-item-action">
        📦 Produtos
    </a>

</div>
@endsection

