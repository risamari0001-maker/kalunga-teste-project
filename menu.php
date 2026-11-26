<?php
session_start();
if (!isset($_SESSION['funcionario_logado'])) { header('Location: index.php'); exit; }
$nome = $_SESSION['funcionario_logado'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Kalunga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<style>
    
    </style>
<body class="bg-body-secondary">
    <div class="container py-5" style="max-width: 100%;">
        <div class="d-flex justify-content-between align-items-center mb-5 p-4 bg-body shadow-sm rounded-4">
            <p><img src="./kalunga_logo.png" width=15% ></p>
            <h4 class="mb-0 fw-semibold">Olá, <span class="text-primary fw-bold"><?= htmlspecialchars($nome) ?></span></h4>
            <a href="logout.php" class="btn btn-outline theme-danger py-2 px-4 fw-semibold">Sair</a>
        </div>

       <div class="row g-4 text-center">
            <div class="col-md-6">
                <div class="card h-100 p-4 border border-subtle-success shadow-sm rounded-4">
                    <div class="card-body justify-content-between">
                        <div>
                            <h3 class="card-title text-success fw-bold mb-2">Registrar saída</h3>
                            <p class="text-muted small">Ação recomendada para iniciar o uso ou a retirada de uma viatura da frota.</p>
                        </div>
                        <a href="retirada.php" class="btn btn-solid theme-success w-100 py-3 mt-4 fw-bold">Nova Retirada</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card p-4 border border-subtle-warning shadow-sm rounded-4">
                    <div class="card-body justify-content-between">
                        <div>
                            <h3 class="card-title text-warning fw-bold mb-2">Registrar Devolução</h3>
                            <p class="text-muted small">Finalize uma retirada pendente informando o odômetro de retorno do veículo.</p>
                        </div>
                        <a href="devolucao.php" class="btn btn-solid theme-warning text-dark w-100 py-3 mt-4 fw-bold">Confirmar Devolução</a>
                    </div>
                </div>


            <div class="col-12 mt-4">
                <div class="card p-4 border border-subtle-primary shadow-sm rounded-4 bg-body-tertiary">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                        <div class="text-center text-md-start">
                            <h4 class="text-primary fw-bold mb-2">Painel Administrativo</h4>
                            <p class="text-muted mb-0 small">Auditoria completa de frotas e emissão de históricos para gerência.</p>
                        </div>
                        <a href="relatorio.php" class="btn btn-solid theme-primary w-100 py-3 mt-4 fw-bold">Abrir Relatório Geral</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</body>
</html>