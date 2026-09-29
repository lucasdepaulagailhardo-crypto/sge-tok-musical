<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}

include('../../php/conexao.php');

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $id = $_POST['id_pagamento'];

    $valor = htmlspecialchars($_POST['valor']);
    $referencia = htmlspecialchars($_POST['referencia']);
    $dataPagamento = $_POST['dataPagamento'];

       // Mês e ano em que o pagamento foi realizado
$mesPagamento = date("Y-m", strtotime($dataPagamento));

// Impede que a referência seja posterior ao mês do pagamento
if ($referencia > $mesPagamento) {

    $_SESSION['mensagem'] =
        "<p class='error' id='erro_login'>
        A referência não pode ser posterior ao mês do pagamento.
        </p>";

    header("Location: Editar_pagamento.php?id=" . $id);
    exit();
}
    

    // Tratamento do valor monetário para formato decimal (ex: 1500.00)
    $valor = str_replace("R$", "", $valor);
    $valor = str_replace(".", "", $valor);
    $valor = str_replace(",", ".", $valor);
    $valor = trim($valor);

    $mesReferencia = $referencia . "-01";

    // Busca o pagamento atual no banco para obter o dia de vencimento original
    $sqlBusca = "SELECT Data_vencimento FROM Pagamento WHERE ID_pagamento = ?";
    $stmtBusca = $conexao->prepare($sqlBusca);
    $stmtBusca->bind_param("i", $id);
    $stmtBusca->execute();
    $resBusca = $stmtBusca->get_result()->fetch_assoc();

    if ($resBusca) {
        $dia = date("d", strtotime($resBusca['Data_vencimento']));
        $dataVencimento = $referencia . "-" . $dia;

        $sqlUpdate = "
        UPDATE Pagamento
        SET
            Valor = ?,
            Mes_referencia = ?,
            Data_pagamento = ?,
            Data_vencimento = ?
        WHERE ID_pagamento = ?";

        $stmtUpdate = $conexao->prepare($sqlUpdate);
        $stmtUpdate->bind_param(
            "ssssi",
            $valor,
            $mesReferencia,
            $dataPagamento,
            $dataVencimento,
            $id
        );

        if ($stmtUpdate->execute()) {
            $_SESSION['mensagem'] = "<p class='ok' id='erro_login'>Pagamento atualizado com sucesso!</p>";
        } else {
            $_SESSION['mensagem'] = "<p class='error' id='erro_login'>Erro ao atualizar pagamento!</p>";
        }
    } else {
        $_SESSION['mensagem'] = "<p class='error' id='erro_login'>Pagamento não encontrado!</p>";
    }

    header("Location: Lista_pagamento.php?id=" . $id);
    exit();
}

if (!isset($_GET['id'])) {
    header("Location:Lista_pagamento.php");
    exit();
}

$id = $_GET['id'];

$sql = "
    SELECT
        Pagamento.*,
        Aluno.Nome_aluno,
        Curso.Nome_curso
    FROM Pagamento
    INNER JOIN Aula ON Pagamento.COD_aula = Aula.ID_aula
    INNER JOIN Aluno ON Aula.COD_aluno = Aluno.ID_aluno
    INNER JOIN Curso ON Aula.COD_curso = Curso.ID_curso
    WHERE Pagamento.ID_pagamento = ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$pagamento = $stmt->get_result()->fetch_assoc();

if (!$pagamento) {
    header("Location:Lista_pagamento.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar pagamento</title>
    <link rel="stylesheet" href="../../styles/Tok.css">
    <link rel="stylesheet" href="../../styles/pagamento.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
</head>

<body>
    <nav>
        <a class="logo" href="Dashboard_adm.php">T<span class="orange">o</span>k Musical</a>
        <div class="mobile-menu">
            <div class="line1"></div>
            <div class="line2"></div>
            <div class="line3"></div>
            <div class="line4"></div>
        </div>

        <ul class="nav-list">
            <li><a href="Dashboard_adm.php">Início</a></li>
            <li><a href="Cadastro_aluno.php">Cadastrar Aluno</a></li>
            <li><a href="Cadastro_professor.php">Cadastrar Professor</a></li>
            <li><a href="Cadastro_curso.php">Cadastrar Curso</a></li>
            <li><a href="Cadastro_aula.php">Cadastrar Aula</a></li>
            <li><a href="Pagamento.php"> Pagamento</a></li>
            <li><a href="../../php/logout.php" onclick="return confirmarSaida();">Sair</a></li>
            <li><a href="Editar_adm.php" class="welcome">Olá, Admin-<?php echo nomeExibido($_SESSION['usuario']); ?></a></li>
        </ul>
    </nav>

    <main class="payment-page">
        <div class="payment">
            <i class='bx bxs-receipt'></i>
            <h1>Editar Pagamento</h1>
            <p>Altere os dados do pagamento selecionado</p>
        </div>

        <?php
        if (isset($_SESSION['mensagem'])) {
            echo $_SESSION['mensagem'];
            unset($_SESSION['mensagem']);
        }
        ?>

        <form method="POST" class="payment-form" id="formPagamento">
            <div class="form-left">
                <h3><i class='bx bx-user'></i> Aluno<span class="obrigatorio"> *</span></h3>
                <div class="input-box">
                    <input type="hidden" name="id_pagamento" value="<?= $pagamento['ID_pagamento']; ?>">
                    <input type="text" value="<?= htmlspecialchars($pagamento['Nome_aluno']); ?>" readonly>
                </div>

                <h3><i class='bx bx-music'></i> Curso<span class="obrigatorio"> *</span></h3>
                <div class="input-box">
                    <input type="text" value="<?= htmlspecialchars($pagamento['Nome_curso']); ?>" readonly>
                </div>
            </div>

            <div class="form-right">
                <h3><i class='bx bx-money'></i> Valor<span class="obrigatorio"> *</span></h3>
                <div class="input-box">
                    <input type="text" name="valor" id="valor" value="R$ <?= number_format($pagamento['Valor'], 2, ",", "."); ?>" required>
                    <i class='bx bx-money'></i>
                </div>

                <h3><i class='bx bx-calendar'></i> Referência<span class="obrigatorio"> *</span></h3>
                <div class="input-box">
                    <input type="month" id="referencia" name="referencia" value="<?= date('Y-m', strtotime($pagamento['Mes_referencia'])); ?>" required>
                    <i class='bx bx-calendar'></i>
                </div>

                <h3><i class='bx bx-calendar-check'></i> Data do Pagamento<span class="obrigatorio"> *</span></h3>
                <div class="input-box">
                    <input type="date" id="dataPagamento" name="dataPagamento" required value="<?= $pagamento['Data_pagamento']; ?>">
                    <i class='bx bx-calendar-check'></i>
                </div>
            </div>

            <div class="payment-actions">
                <button type="submit" class="register">
                    <i class='bx bx-check-circle'></i>
                    Salvar
                </button>
            </div>
        </form>
    </main>

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/ocult.js"></script>
    <script src="../../js/maskFormatter.js"></script>
    <script src="../../js/clear.js"></script>
</body>

</html>