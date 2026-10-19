<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}

include('../../php/conexao.php');
$id = $_GET['id'];

// Busca os dados do curso pelo ID recebido pela URL e armazena as informações encontradas.
$sql = "SELECT * FROM Curso WHERE ID_curso =?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$dadoscurso = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $curso = htmlspecialchars($_POST['curso']);
    $valor = htmlspecialchars($_POST['valor']);

    $sqlVerificacao = "SELECT ID_curso FROM Curso WHERE Nome_curso = ? AND ID_curso != ?";

        $stmtVerificacao = $conexao->prepare($sqlVerificacao);
        $stmtVerificacao->bind_param("si", $curso, $id);
        $stmtVerificacao->execute();
        $resultadoVerificacao = $stmtVerificacao->get_result();

        if ($resultadoVerificacao -> num_rows > 0) {

            $_SESSION['mensagem'] = "<p class='error' id='erro_login'>Já existe um curso com esse nome!</p>";
            header("Location: Lista_cursos.php?id=" . $id);
            exit();
        }
    
    else {
    //Atualiza os dados do curso
    $sql =  "UPDATE Curso
        SET Nome_curso = ?,
            Valor_curso = ?
        WHERE ID_curso = ?";

$valor = str_replace("R$", "", $valor);
$valor = str_replace(".", "", $valor);
$valor = str_replace(",", ".", $valor);
$valor = trim($valor);

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param(
        "sdi",
        $curso,
        $valor,
        $id
    );

    if ($stmt->execute()) {



        $_SESSION['mensagem'] = "<p class='ok' id='erro_login'> Dados atualizados com sucesso!";
    } else {
        $_SESSION['mensagem'] = "<p class='error' id='erro_login'> Erro ao atualizar os dados.";
    }

    header("Location: Lista_cursos.php?id=" . $id);
    exit();
}
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Curso</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
    <link rel="stylesheet" href="../../styles/curso.css">
    <link rel="stylesheet" href="../../styles/Tok.css">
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

    <main class="container">
        <i class='bx bx-edit wrapper'></i>
        <form method="POST">
            <h1>Editar Curso</h1>
            <h5>Atualize o nome do instrumento</h5>



            <div class="input-box">
                <label class="labels" for="nome"><b>Nome do instrumento </b></label>
                <input name="curso" value="<?php echo $dadoscurso['Nome_curso']; ?>" type="text" id="nome" pattern="[A-Za-zÀ-ÿ\s]+" required>
                <i class='bx bxs-piano'></i>
            </div>

            <div class="input-box">
                <label class='labels' for="valor"><b>Valor</b></label>
                <input placeholder="R$ 0,00" type="text" name="valor" value="R$ <?= number_format($dadoscurso['Valor_curso'], 2, ",", "."); ?>" id="valor" inputmode="decimal" required>
                    <i class='bx bx-money'></i>
            </div>

            <button type="submit" class="register wrapper">Salvar
                <i class='bx bx-save'></i>
            </button>

        </form>
    </main>


    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/maskFormatter.js"></script>
    <script src="../../js/logout.js"></script>

</body>

</html>