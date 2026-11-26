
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

// Inicializa as mensagens de retorno.
$sucesso = '';
$erro = '';

// Busca a retirada pendente mais recente do funcionário.
// IMPORTANTE: agora também buscamos SaidaKM para comparar
// com a quilometragem informada na devolução.
$stmt = $pdo->prepare("
    SELECT
        ID,
        retirada,
        veiculo_retirado,
        SaidaKM
    FROM carros
    WHERE funcionario = :nome
      AND devolucao IS NULL
    ORDER BY ID DESC
    LIMIT 1
");

// Executa a consulta utilizando o nome do funcionário.
$stmt->execute([':nome' => $nome]);

// Recupera os dados da retirada pendente.
$pendente = $stmt->fetch(PDO::FETCH_ASSOC);


// Verifica se o formulário foi enviado e existe uma retirada pendente.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pendente) {

    // Recupera o KM informado no formulário.
    $km_informado = $_POST['km_entrega'] ?? '';

    // Verifica se o valor é numérico e finito.
    if (
        !is_numeric($km_informado) ||
        !is_finite((float) $km_informado)
    ) {

        // Impede o processamento de um valor inválido.
        $erro = "Informe uma quilometragem válida.";

    } else {

        // Converte o valor informado para número decimal.
        $km_entrega = (float) $km_informado;

        // Recupera o KM registrado na retirada do veículo.
        $km_saida = (float) $pendente['SaidaKM'];

        // Verifica se o KM de entrada é menor que o KM de saída.
        if ($km_entrega < $km_saida) {

            // Bloqueia a devolução e apresenta uma mensagem.
            $erro = "Erro: o KM de entrada não pode ser inferior "
                  . "ao KM de saída. KM de saída registrado: "
                  . number_format($km_saida, 2, ',', '.')
                  . " KM.";

        } else {

            // Obtém a data e hora atuais.
            $agora = date('Y-m-d H:i:s');

            // Prepara a atualização do registro da devolução.
            // A condição devolucao IS NULL impede atualizar
            // um registro que já tenha sido encerrado.
            $sql = "
                UPDATE carros
                SET devolucao = :devolucao,
                    km_entrega = :km_entrega
                WHERE ID = :id
                  AND devolucao IS NULL
            ";

            // Prepara o comando SQL.
            $up = $pdo->prepare($sql);

            // Executa a atualização com os valores informados.
            $up->execute([
                ':devolucao' => $agora,
                ':km_entrega' => $km_entrega,
                ':id' => $pendente['ID']
            ]);

            // Verifica se o registro foi atualizado.
            if ($up->rowCount() === 1) {

                // Informa que a devolução foi registrada.
                $sucesso = "Viatura retornada e registro de chegada encerrado!";

            } else {

                // Informa que não foi possível atualizar o registro.
                $erro = "Não foi possível registrar a devolução. "
                      . "Verifique se ela já foi realizada.";
            }
        }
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

    <!-- Título exibido na aba do navegador. -->
    <title>Devolução de Veículo - Kalunga</title>

    <!-- Importa o CSS do Bootstrap. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe"
          crossorigin="anonymous">
</head>

<body class="bg-body-secondary py-5">

    <!-- Container principal da página. -->
    <div class="container" style="max-width: 650px;">

        <!-- Cartão que contém o formulário. -->
        <div class="card shadow-lg p-4 rounded-4 border-0">

            <!-- Título do formulário. -->
            <h3 class="text-warning mb-4 fw-bold">
                Formulário de Chegada
            </h3>


            <!-- Exibe a mensagem de sucesso após a devolução. -->
            <?php if (!empty($sucesso)): ?>

                <div class="alert alert-success p-3 rounded-3 mb-4" role="alert">
                    <?= htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8') ?>
                </div>

                <!-- Botão para retornar ao menu. -->
                <a href="menu.php"
                   class="btn btn-solid theme-secondary w-100 py-2 fw-semibold">
                    Voltar ao Menu
                </a>


            <!-- Verifica se existe uma retirada pendente. -->
            <?php elseif ($pendente): ?>

                <!-- Exibe informações sobre o veículo pendente. -->
                <div class="alert alert-info bg-subtle-primary text-emphasis-primary border-0 p-3 rounded-3 mb-4 fs-sm">

                    Você possui uma pendência ativa com o veículo

                    <strong>
                        <?= htmlspecialchars($pendente['veiculo_retirado'], ENT_QUOTES, 'UTF-8') ?>
                    </strong>

                    retirado em:

                    <?= date('d/m/Y \à\s H:i', strtotime($pendente['retirada'])) ?>.

                    <!-- Exibe o KM registrado na saída. -->
                    <br><br>

                    <strong>KM de saída registrado:</strong>

                    <?= number_format((float) $pendente['SaidaKM'], 2, ',', '.') ?> KM.

                </div>


                <!-- Exibe a mensagem de erro quando a validação falha. -->
                <?php if (!empty($erro)): ?>

                    <div class="alert alert-danger p-3 rounded-3 mb-4" role="alert">

                        <!-- Apresenta a mensagem de erro com segurança. -->
                        <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>

                    </div>

                <?php endif; ?>


                <!-- Formulário de devolução. -->
                <form method="POST">

                    <div class="form-field mb-4">

                        <!-- Identificação do campo de quilometragem. -->
                        <label class="form-label fw-medium text-secondary">
                            Quilometragem Final (KM Entrega)
                        </label>

                        <!--
                            Campo numérico para o KM de entrada.

                            O atributo min utiliza o KM de saída
                            registrado no banco de dados.

                            Assim, o navegador também impede valores
                            inferiores ao KM inicial.
                        -->
                        <input
                            type="number"
                            step="0.01"
                            min="<?= htmlspecialchars((string) $pendente['SaidaKM'], ENT_QUOTES, 'UTF-8') ?>"
                            name="km_entrega"
                            class="form-control form-control-lg fs-sm"
                            placeholder="Ex: 12600.20"
                            value="<?= htmlspecialchars($_POST['km_entrega'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >

                        <!-- Orientação para o funcionário. -->
                        <!--<small class="text-secondary">
                            O KM de entrada deve ser igual ou superior ao KM de saída.
                        </small>-->

                    </div>


                    <!-- Botões de confirmação e cancelamento. -->
                    <div class="d-flex gap-3">

                        <!-- Envia os dados para processamento no PHP. -->
                        <button type="submit"
                                class="btn btn-solid theme-warning text-dark w-100 py-3 fw-bold">
                            Confirmar Retorno
                        </button>

                        <!-- Retorna ao menu sem registrar a devolução. -->
                        <a href="menu.php"
                           class="btn btn-outline theme-secondary w-50 py-3 fw-semibold">
                            Cancelar
                        </a>

                    </div>

                </form>


            <!-- Caso não exista retirada pendente. -->
            <?php else: ?>

                <div class="alert alert-danger bg-subtle-danger text-emphasis-danger border-0 p-3 text-center rounded-3 mb-4 fs-sm">

                    Você não possui veículos pendentes de devolução em nosso banco de dados.

                </div>

                <!-- Botão para retornar ao menu. -->
                <a href="menu.php"
                   class="btn btn-solid theme-secondary w-100 py-2 fw-semibold">
                    Voltar ao Menu
                </a>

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
