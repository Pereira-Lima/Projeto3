@extends('layout.app')

@section('content')
<div class="container">
    <h1>Orçamentos</h1>

    <a href="{{ route('orcamentos.create') }}" class="btn btn-primary mb-3">Novo Orçamento</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Data</th>
                <th>Status</th>
                <th>Total</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orcamentos as $o)
                <tr>
                    <td>{{ $o->id }}</td>
                    <td>{{ $o->cliente->nome }}</td>
                    <td>{{ $o->data_orcamento }}</td>
                    <td>{{ $o->status }}</td>
                    <td>R$ {{ number_format($o->valor_total, 2, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('orcamentos.show', $o) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('orcamentos.edit', $o) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('orcamentos.destroy', $o) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Excluir?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $orcamentos->links() }}
</div>
@endsection
