<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['funcionario']);
    $senha = $_POST['senha'];

    if ($senha === 'admin' && !empty($nome)) {
        $_SESSION['funcionario_logado'] = $nome;
        header('Location: menu.php');
        exit;
    } else {
        $erro = "Nome ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalunga - Controle de Veículos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
</head>
<body class="bg-body-secondary d-flex align-items-center justify-content-center dvh-100">
    <div class="card shadow-lg p-5 rounded-4" style="width: 420px; border-top: 5px solid var(--bs-blue-500);">
        <div class="text-center mb-4">
            <h1 class="text-primary fw-bold mb-1 fs-2">Kalunga</h1>
            <p class="text-muted small">Controle de Saída de Veículos</p>
        </div>
        
        <?php if(isset($erro)): ?>
            <div class="alert alert-danger p-3 text-center fs-sm" role="alert"><?= $erro ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-field mb-3">
                <label class="form-label fw-semibold text-secondary">Nome do Funcionário</label>
                <input type="text" name="funcionario" class="form-control form-control-lg fs-sm" placeholder="Ex: Sergio Rabelo" required>
            </div>
            <div class="form-field mb-4">
                <label class="form-label fw-semibold text-secondary">Senha de Acesso</label>
                <input type="password" name="senha" class="form-control form-control-lg fs-sm" placeholder="Digite a senha" required>
            </div>
            <button type="submit" class="btn btn-solid theme-primary btn-lg w-100 fw-bold">Entrar no Sistema</button>
        </form>
    </div>

    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</body>
</html>