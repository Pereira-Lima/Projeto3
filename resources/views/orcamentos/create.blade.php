@extends('layout.app')

@section('content')
    <div class="container">
        <h1>Novo Orçamento</h1>

        <form action="{{ route('orcamentos.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Cliente</label>
                <select name="cliente_id" class="form-control">
                    @foreach ($clientes as $c)
                        <option value="{{ $c->id }}">{{ $c->nome }}</option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-success">Criar</button>
        </form>
    </div>
@endsection