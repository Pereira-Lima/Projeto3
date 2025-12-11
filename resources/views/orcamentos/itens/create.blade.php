@extends('layout.app')

@section('title', 'Adicionar Item')

@section('content')

<h2 class="mb-4">Adicionar Item ao Orçamento #{{ $orcamento->id }}</h2>

<form action="{{ route('itens.store', $orcamento->id) }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Produto</label>
        <select name="produto_id" class="form-control" required>
            <option value="">Selecione</option>
            @foreach($produtos as $p)
                <option value="{{ $p->id }}">{{ $p->nome }} - R$ {{ number_format($p->valor, 2, ',', '.') }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Quantidade</label>
        <input type="number" name="quantidade" class="form-control" required min="1">
    </div>

    <button class="btn btn-primary">Adicionar</button>
</form>

@endsection
