@extends('layout.app')

@section('content')
    <div class="container">
        <h1>Editar Orçamento</h1>

        <form action="{{ route('orcamentos.update', $orcamento) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Cliente</label>
                <select name="cliente_id" class="form-control">
                    @foreach ($clientes as $c)
                        <option value="{{ $c->id }}" {{ $c->id == $orcamento->cliente_id ? 'selected' : '' }}>
                            {{ $c->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option {{ $orcamento->status == 'Aberto' ? 'selected' : '' }}>Aberto</option>
                    <option {{ $orcamento->status == 'Aprovado' ? 'selected' : '' }}>Aprovado</option>
                    <option {{ $orcamento->status == 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                </select>
            </div>

            <button class="btn btn-primary">Salvar</button>
        </form>
    </div>
@endsection