<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}
include('../../php/conexao.php');
$id = $_GET['id'];
// Busca os dados do professor pelo ID recebido pela URL e armazena as informações encontradas.
$sql = "SELECT * FROM Professor WHERE ID_professor = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$dadosprofessor = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $professor = htmlspecialchars($_POST['professor']);
    $telefone = htmlspecialchars($_POST['telefone']);
    $email = htmlspecialchars($_POST['email']);

    if (isset($_POST['tipo'])) {
        $tipo = "ADM";
    } else {
        $tipo = "PROF";
    }

    $sqlVerificacao = "SELECT ID_professor FROM Professor WHERE Email_professor = ? AND ID_professor != ?";

        $stmtVerificacao = $conexao->prepare($sqlVerificacao);
        $stmtVerificacao->bind_param("si", $email, $id);
        $stmtVerificacao->execute();
        $resultadoVerificacao = $stmtVerificacao->get_result();

        if ($resultadoVerificacao -> num_rows > 0) {

            $_SESSION['mensagem'] = "<p class='error' id='erro_login'>Já existe um professor com esse email!</p>";
            header("Location: Lista_professores.php?id=" . $id);
            exit();
        }

    else {
    //Atualiza os dados do professor
    $sql = "UPDATE Professor
            SET Nome_professor = ?,
                Telefone_professor = ?,
                Email_professor = ?,
                Tipo_professor = ?
            WHERE ID_professor = ?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param(
        "ssssi",
        $professor,
        $telefone,
        $email,
        $tipo,
        $id
    );

    if ($stmt->execute()) {



        $_SESSION['mensagem'] = "<p class='ok' id='erro_login'> Dados atualizados com sucesso!";
    } else {
        $_SESSION['mensagem'] = " <p class='error' id='erro_login'>Erro ao atualizar os dados.";
    }

    header("Location: Lista_professores.php?id=" . $id);
    exit();
} 
}
?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Professor</title>
    <link
        href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
        rel='stylesheet'>
    <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
    <link rel="stylesheet" href="../../styles/professor.css">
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
            <h1>Editar Professor</h1>
            <h5>Atualize os dados do professor</h5>



            <div class="input-box">
                <label class="labels" for="nome"><b>Nome do professor </b></label>
                <input name="professor" value="<?php echo $dadosprofessor['Nome_professor']; ?>" type="text" id="nome" required pattern="[A-Za-zÀ-ÿ\s]+">
                <i class='bx bx-edit-alt'></i>
            </div>
            <div class="input-box">
                <label class="labels" for="tel"><b>Telefone</b></label>
                <input name="telefone" value="<?php echo $dadosprofessor['Telefone_professor']; ?>" type="tel" id="tel" required maxlength="15" pattern="\(\d{2}\)\s\d{5}-\d{4}">
                <i class='bx bx-phone'></i>
            </div>
            <div class="input-box">
                <label class="labels" for="email"><b>Email </b></label>
                <input name="email" value="<?php echo $dadosprofessor['Email_professor']; ?>" type="email" id="email" required>
                <i class="bx bx-envelope"></i>
            </div>
            <div class="checkbox">
                <label class="labels"><b>Habilitar como administrador</b></label>
                <input type="checkbox" id="adm" name="tipo" value="ADM" <?php echo ($dadosprofessor['Tipo_professor'] == 'ADM') ? 'checked' : ''; ?>>
            </div>

           


            <button type="submit" class="register wrapper">Salvar
                <i class='bx bx-save'></i>
            </button>



            </a>

        </form>
    </main>

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/maskFormatter.js"></script>
    <script src="../../js/password.js"></script>

</body>

</html>