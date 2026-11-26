
<?php
// Inicia ou recupera a sessão do funcionário.
session_start();

// Carrega a conexão com o banco de dados.
require 'db.php';

// Verifica se o funcionário está autenticado.
if (!isset($_SESSION['funcionario_logado'])) {
    header('Location: index.php');
    exit;
}

// Recupera o nome do funcionário conectado.
$nome = $_SESSION['funcionario_logado'];

// Inicializa as mensagens.
$sucesso = '';
$erro = '';

// Inicializa os campos para preservar os valores digitados.
$motivo = '';
$num_veiculo = '';
$veiculo = '';
$km_saida = '';

// Verifica se o formulário foi enviado.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recupera os dados enviados pelo formulário.
    $motivo = trim($_POST['motivo_retirada'] ?? '');
    $num_veiculo = trim($_POST['num_veiculo'] ?? '');
    $veiculo = trim($_POST['veiculo_retirado'] ?? '');
    $km_saida = trim($_POST['SaidaKM'] ?? '');

    // Valida o motivo da retirada.
    if ($motivo === '') {

        $erro = "Informe o motivo da retirada.";

    // Valida o número do veículo.
    } elseif (
        filter_var($num_veiculo, FILTER_VALIDATE_INT) === false ||
        (int) $num_veiculo < 1
    ) {

        $erro = "Informe um número de veículo válido.";

    // Valida o modelo do veículo.
    } elseif ($veiculo === '') {

        $erro = "Informe o modelo do veículo.";

    // Valida se o KM informado é numérico e finito.
    } elseif (
        !is_numeric($km_saida) ||
        !is_finite((float) $km_saida)
    ) {

        $erro = "Informe uma quilometragem válida.";

    // Impede quilometragem negativa.
    } elseif ((float) $km_saida < 0) {

        $erro = "O KM de saída não pode ser negativo.";

    } else {

        // Converte os valores para seus tipos adequados.
        $num_veiculo = (int) $num_veiculo;
        $km_saida = (float) $km_saida;

        // Obtém a data e hora atuais.
        $agora = date('Y-m-d H:i:s');

        // Prepara o comando SQL para registrar a retirada.
        $sql = "
            INSERT INTO carros (
                retirada,
                funcionario,
                motivo_retirada,
                num_veiculo,
                veiculo_retirado,
                SaidaKM
            )
            VALUES (
                :retirada,
                :funcionario,
                :motivo,
                :num_veiculo,
                :veiculo,
                :km_saida
            )
        ";

        // Prepara o comando SQL utilizando PDO.
        $stmt = $pdo->prepare($sql);

        // Executa a inserção dos dados no banco.
        $stmt->execute([
            ':retirada' => $agora,
            ':funcionario' => $nome,
            ':motivo' => $motivo,
            ':num_veiculo' => $num_veiculo,
            ':veiculo' => $veiculo,
            ':km_saida' => $km_saida
        ]);

        // Define a mensagem de sucesso.
        $sucesso = "Retirada do veículo nº "
                 . $num_veiculo
                 . " gravada com sucesso!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- Define a codificação de caracteres. -->
    <meta charset="UTF-8">

    <!-- Ajusta a página para dispositivos móveis. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Título da página. -->
    <title>Retirada de Veículo - Kalunga</title>

    <!-- Importa o CSS do Bootstrap. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe"
          crossorigin="anonymous">
</head>

<body class="bg-body-secondary py-5">

    <!-- Container principal do formulário. -->
    <div class="container" style="max-width: 650px;">

        <!-- Cartão que envolve o conteúdo. -->
        <div class="card shadow-lg p-4 rounded-4 border-0">

            <!-- Título do formulário. -->
            <h3 class="text-success mb-4 fw-bold">
                Formulário de Saída
            </h3>

            <!-- Exibe mensagem de sucesso. -->
            <?php if ($sucesso !== ''): ?>

                <div class="alert alert-success p-3 rounded-3 mb-4" role="alert">
                    <?= htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8') ?>
                </div>

                <!-- Retorna ao menu após o registro. -->
                <a href="menu.php"
                   class="btn btn-solid theme-secondary w-100 py-2 fw-semibold">
                    Voltar ao Menu
                </a>

            <?php else: ?>

                <!-- Exibe mensagem de erro, se houver. -->
                <?php if ($erro !== ''): ?>

                    <div class="alert alert-danger p-3 rounded-3 mb-4" role="alert">
                        <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
                    </div>

                <?php endif; ?>

                <!-- Formulário de registro da saída. -->
                <form method="POST">

                    <!-- Campo do motivo da retirada. -->
                    <div class="form-field mb-3">

                        <label class="form-label fw-medium text-secondary">
                            Motivo da Retirada
                        </label>

                        <input
                            type="text"
                            name="motivo_retirada"
                            class="form-control form-control-lg fs-sm"
                            placeholder="Ex: Entrega de suprimentos"
                            value="<?= htmlspecialchars($motivo, ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >

                    </div>

                    <!-- Linha com número e modelo do veículo. -->
                    <div class="row g-3 mb-3">

                        <!-- Número do veículo. -->
                        <div class="col-md-4 form-field">

                            <label class="form-label fw-medium text-secondary">
                                Nº do Veículo
                            </label>

                            <input
                                type="number"
                                name="num_veiculo"
                                class="form-control form-control-lg fs-sm"
                                placeholder="Nº"
                                value="<?= htmlspecialchars((string) $num_veiculo, ENT_QUOTES, 'UTF-8') ?>"
                                required
                                min="1"
                            >

                        </div>

                        <!-- Modelo do veículo. -->
                        <div class="col-md-8 form-field">

                            <label class="form-label fw-medium text-secondary">
                                Modelo do Veículo
                            </label>

                            <input
                                type="text"
                                name="veiculo_retirado"
                                class="form-control form-control-lg fs-sm"
                                placeholder="Ex: VW Gol 1.0"
                                value="<?= htmlspecialchars($veiculo, ENT_QUOTES, 'UTF-8') ?>"
                                required
                            >

                        </div>

                    </div>

                    <!-- Campo da quilometragem inicial. -->
                    <div class="form-field mb-4">

                        <label class="form-label fw-medium text-secondary">
                            Quilometragem Inicial (KM Saída)
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            name="SaidaKM"
                            class="form-control form-control-lg fs-sm"
                            placeholder="Ex: 12450.50"
                            value="<?= htmlspecialchars((string) $km_saida, ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >

                        <small class="text-secondary">
                            Informe a quilometragem atual apresentada no painel do veículo.
                        </small>

                    </div>

                    <!-- Botões de confirmação e cancelamento. -->
                    <div class="d-flex gap-3">

                        <button
                            type="submit"
                            class="btn btn-solid theme-success w-100 py-3 fw-bold">
                            Confirmar Saída
                        </button>

                        <a
                            href="menu.php"
                            class="btn btn-outline theme-secondary w-50 py-3 fw-semibold">
                            Cancelar
                        </a>

                    </div>

                </form>

            <?php endif; ?>

        </div>
    </div>

    <!-- Importa o JavaScript do Bootstrap. -->
    <script type="module"
            src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL"
            crossorigin="anonymous">
    </script>

</body>
</html>
