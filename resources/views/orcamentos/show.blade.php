@extends('layout.app')

@section('content')
    <div class="container">
        <h1>Detalhes do Orçamento</h1>

        <p><strong>ID:</strong> {{ $orcamento->id }}</p>
        <p><strong>Cliente:</strong> {{ $orcamento->cliente->nome }}</p>
        <p><strong>Data:</strong> {{ $orcamento->data_orcamento }}</p>
        <p><strong>Status:</strong> {{ $orcamento->status }}</p>
        <p><strong>Total:</strong> R$ {{ number_format($orcamento->valor_total, 2, ',', '.') }}</p>

        <h3 class="mt-4">Itens do Orçamento</h3>

<a href="{{ route('itens.create', $orcamento->id) }}" class="btn btn-success mb-3">
    ➕ Adicionar Item
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Produto</th>
            <th>Qtd</th>
            <th>Valor Unitário</th>
            <th>Total</th>
            <th>Ações</th>
        </tr>
    </thead>

    <tbody>
        @foreach($orcamento->itens as $item)
        <tr>
            <td>{{ $item->produto->nome }}</td>
            <td>{{ $item->quantidade }}</td>
            <td>R$ {{ number_format($item->valor_unitario, 2, ',', '.') }}</td>
            <td>R$ {{ number_format($item->valor_total, 2, ',', '.') }}</td>
            <td>
                <form action="{{ route('itens.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Excluir item?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Excluir</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>


        <a href="{{ route('orcamentos.index') }}" class="btn btn-secondary">Voltar</a>
    </div>
@endsection