<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Padaria Express - Sistema de Gestão</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand { font-weight: bold; letter-spacing: 0.5px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand text-warning" href="index.php">
            <i class="bi bi-shop"></i> Padaria Express
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php"><i class="bi bi-cart-check"></i> Frente de Caixa (PDV)</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="produtos.php"><i class="bi bi-box-seam"></i> Produtos e Fornada</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="vendas.php"><i class="bi bi-receipt"></i> Histórico de Vendas</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="container pb-5">