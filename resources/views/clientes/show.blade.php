@extends('layout.app')

@section('content')
    <div class="container">
        <h1>Cliente: {{ $cliente->nome }}</h1>

        <p><strong>CPF/CNPJ:</strong> {{ $cliente->cpf_cnpj }}</p>
        <p><strong>Email:</strong> {{ $cliente->email }}</p>
        <p><strong>Telefone:</strong> {{ $cliente->telefone }}</p>
        <p><strong>Endereço:</strong> {{ $cliente->endereco }}</p>

        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Voltar</a>
        <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-warning">Editar</a>
    </div>
@endsection