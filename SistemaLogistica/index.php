<!doctype html>
<html lang="pt-br" data-bs-theme="dark">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Sistema Logistíca</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Clientes
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?tabela=cliente&acao=novo">Novo cliente</a></li>
                            <li><a class="dropdown-item" href="index.php?tabela=cliente&acao=listar">Listar clientes</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Motoristas
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?tabela=motorista&acao=novo">Novo motorista</a></li>
                            <li><a class="dropdown-item" href="index.php?tabela=motorista&acao=listar">Listar motorista</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Pedidos
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?tabela=pedido&acao=novo">Novo Pedido</a></li>
                            <li><a class="dropdown-item" href="index.php?tabela=pedido&acao=listar">Listar Pedidos</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Remessas
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?tabela=remessa&acao=novo">Nova Remessa</a></li>
                            <li><a class="dropdown-item" href="index.php?tabela=remessa&acao=listar">Listar Remessas</a></li>
                        </ul>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
    <div class="container">
        <div class="row">
            <div class="col mt-5">
                <?php
                    include("config.php");
                    $tabela = $_REQUEST["tabela"] ?? 'home';
                    switch($tabela){
                        case "cliente":
                            include("cliente/controller.php");
                            break;

                        case "motorista":
                            include("motorista/controller.php");
                            break;

                        case "pedido":
                            include("pedido/controller.php");
                            break;

                        case "remessa":
                            include("remessa/controller.php");
                            break;

                        case "endereco":
                            include("endereco/controller.php");
                            break;

                        case "itempedido":
                            include("itempedido/controller.php");
                            break;

                        case "pedidoremessa":
                            include("pedidoremessa/controller.php");
                            break;

                        default: 
                            print "<h1>Bem vindos ao Sistema Logística!</h1>";
                            break;
                    }
                ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>