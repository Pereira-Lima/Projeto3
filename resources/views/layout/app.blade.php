<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ERP</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- MENU SUPERIOR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">
                🏭 PROJETO ERP
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarERP">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarERP">
                <ul class="navbar-nav ms-auto">

                    <!-- MENU VENDAS COM DROPDOWN -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            Vendas
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('orcamentos.index') }}">Orçamentos</a></li>
                            <li><a class="dropdown-item" href="#">Vendas</a></li>
                            <li><a class="dropdown-item" href="#">Contas a Receber</a>
                            </li>
                        </ul>
                    </li>

                    <!-- CLIENTES -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('clientes.index') }}">Clientes</a>
                    </li>

                    <!-- PRODUTOS -->
                    <li class="nav-item">
                        <a class="nav-link" href="#">Produtos</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- CONTEÚDO DAS PÁGINAS -->
    <div class="container">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>