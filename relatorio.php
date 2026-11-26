<?php
session_start();
require 'db.php';
if (!isset($_SESSION['funcionario_logado'])) { header('Location: index.php'); exit; }

$stmt = $pdo->query("SELECT * FROM carros ORDER BY ID DESC");
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório Geral - Kalunga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <style>
        @media print {
            .no-print { display: none !important; }
            .card { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-body-secondary py-4">
    <div class="container-fluid px-5">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 p-4 bg-body shadow-sm rounded-4">
            <div>
                <h2 class="text-primary fw-bold mb-1 fs-3"><img src="./kalunga_logo.png" width=12%></h2>
                <p class="text-muted mb-0 small">Painel de Controle e Auditoria de Frotas</p>
            </div>
            <div class="d-flex gap-2 no-print">
                <a href="menu.php" class="btn btn-outline theme-secondary px-4 py-2 fw-semibold">Voltar ao Menu</a>
                <button onclick="window.print()" class="btn btn-solid theme-primary px-4 py-2 fw-bold">Imprimir</button>
            </div>
        </div>

        <div class="card shadow-md border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-inverse theme-contrast fw-bold py-3 fs-md">
                Histórico Geral de Movimentações
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0 fs-sm">
                        <thead class="table-secondary font-monospace">
                            <tr>
                                <th>Data Saída</th>
                                <th>Hora Saída</th>
                                <th>Funcionário</th>
                                <th>Motivo da Viagem</th>
                                <th class="text-center">Cod. Carro</th>
                                <th>Modelo do Veículo</th>
                                <th>KM Inicial</th>
                                <th>Data Retorno</th>
                                <th>Hora Retorno</th>
                                <th>KM Final</th>
                                <th class="text-center no-print">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($registros) > 0): ?>
                                <?php foreach ($registros as $row): ?>
                                    <tr>
                                        <td><?= date('d/m/Y', strtotime($row['retirada'])) ?></td>
                                        <td><?= date('H:i', strtotime($row['retirada'])) ?></td>
                                        <td class="fw-semibold text-primary"><?= htmlspecialchars($row['funcionario']) ?></td>
                                        <td><?= htmlspecialchars($row['motivo_retirada']) ?></td>
                                        <td class="text-center"><span class="badge badge-subtle theme-secondary px-3 py-1 font-monospace"><?= $row['num_veiculo'] ?></span></td>
                                        <td class="fw-medium"><?= htmlspecialchars($row['veiculo_retirado']) ?></td>
                                        <td class="font-monospace"><?= number_format($row['SaidaKM'], 2, ',', '.') ?></td>
                                        
                                        <td><?= $row['devolucao'] ? date('d/m/Y', strtotime($row['devolucao'])) : '<span class="text-muted">—</span>' ?></td>
                                        <td><?= $row['devolucao'] ? date('H:i', strtotime($row['devolucao'])) : '<span class="text-muted">—</span>' ?></td>
                                        <td class="font-monospace"><?= $row['km_entrega'] ? number_format($row['km_entrega'], 2, ',', '.') : '<span class="text-muted">—</span>' ?></td>
                                        
                                        <td class="text-center no-print">
                                            <?php if ($row['devolucao']): ?>
                                                <span class="badge bg-success-subtle text-success px-3 py-1.5 rounded-pill fw-semibold">Encerrado</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning-subtle text-warning px-3 py-1.5 rounded-pill fw-semibold">Em Uso</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-5 fs-md">Nenhuma movimentação foi registrada na base de dados até o momento.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</body>
</html>
