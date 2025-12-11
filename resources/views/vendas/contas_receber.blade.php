@extends('layout.app')

@section('title', 'Contas a Receber')

@section('content')
<h1 class="mb-4">Contas a Receber</h1>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Cliente</th>
            <th>Valor</th>
            <th>Data da Venda</th>
            <th>Vencimento</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($contas as $conta)
        <tr>
            <td>{{ $conta->cliente->nome }}</td>
            <td>R$ {{ number_format($conta->valor, 2, ',', '.') }}</td>
            <td>{{ date('d/m/Y', strtotime($conta->data_venda)) }}</td>
            <td>{{ date('d/m/Y', strtotime($conta->vencimento)) }}</td>
            <td>
                @if($conta->status == 'Pago')
                    <span class="badge bg-success">Pago</span>
                @else
                    <span class="badge bg-warning">Pendente</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
