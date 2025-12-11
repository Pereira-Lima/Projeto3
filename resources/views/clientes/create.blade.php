@extends('layout.app')

@section('content')
    <div class="container">
        <h1>Novo Cliente</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('clientes.store') }}" method="POST">
            @csrf
            @include('clientes._form')
            <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Voltar</a>
            <button class="btn btn-primary">Salvar</button>
        </form>
    </div>
@endsection