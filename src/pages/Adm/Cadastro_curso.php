<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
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
    <link rel="stylesheet" href="../../styles/Tok.css">
    <link rel="stylesheet" href="../../styles/curso.css">
</head>

<body>

    <?php

    include('../../php/conexao.php');

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $curso = htmlspecialchars($_POST['curso']);
        $valor = htmlspecialchars($_POST['valor']);



    // Busca no banco o ID e o status do curso que possui o nome informado.
        $sql = "SELECT ID_curso, Status_curso
        FROM Curso
        WHERE Nome_curso = ?";

        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("s", $curso);
        $stmt->execute();

    // Verifica se o curso foi encontrado e, caso tenha sido, pega seus dados para confirmar se ele está ativo.
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {

            $dados = $resultado->fetch_assoc();

            if ($dados['Status_curso'] == 'ATIVO') {

                $_SESSION['mensagem'] = "<p class='error' id='erro_login'>Este curso já está cadastrado!</p>";

                //Caso encontra-lo reativa
            } else {

                $sql = "UPDATE Curso
                SET Status_curso = 'ATIVO'
                WHERE ID_curso = ?";

                $stmt = $conexao->prepare($sql);
                $stmt->bind_param("i", $dados['ID_curso']);
                $stmt->execute();

                $_SESSION['mensagem'] = "<p class='ok' id='erro_login'>Curso reativado com sucesso!</p>";
            }

            header("Location: Cadastro_curso.php");
            exit();
        }
    //Cadastra o curso
        $sql = "INSERT INTO Curso (Nome_curso, Valor_curso, Status_curso)
        VALUES (?, ?, ?)";
        $status = "ATIVO";

        $stmt = $conexao->prepare($sql);

        $valor = str_replace("R$", "", $valor);
        $valor = str_replace(".", "", $valor);
        $valor = str_replace(",", ".", $valor);
        $valor = trim($valor);

        $stmt->bind_param(
            "sds",
            $curso,
            $valor,
            $status

        );

        if ($stmt->execute()) {

            $_SESSION['mensagem'] = "<p class='ok' id='erro_login'>Cadastro realizado com sucesso!</p>";
        } else {

            $_SESSION['mensagem'] = "<p class='error' id='erro_login'>Erro ao cadastrar curso: " . $conexao->error . "</p>";
        }


        header("Location: Cadastro_curso.php");
        exit();
    }

    ?>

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
        <i class='bx bx-music wrapper'></i>
        <form method="POST">
            <h1>Cadastro de Curso</h1>
            <h5>Informe o nome do instrumento</h5>

            <?php
            if (isset($_SESSION['mensagem'])) {
                echo $_SESSION['mensagem'];
                unset($_SESSION['mensagem']);
            }
            ?>



            <div class="input-box">
                <label class="labels" for="nome"><b>Nome do instrumento </b></label>
                <input placeholder="Digite o nome do instrumento musical" name="curso" type="text" id="nome" pattern="[A-Za-zÀ-ÿ\s]+" required>
                <i class='bx bxs-piano'></i>
            </div>

            <div class="input-box">
                <label class='labels' for="valor"><b>Valor</b></label>
                <input placeholder="R$ 0,00" type="text" name="valor" id="valor" inputmode="decimal" required>
                    <i class='bx bx-money'></i>
            </div>

            <button type="submit" class="register wrapper">Registrar Curso
                <i class='bx bx-save'></i>
            </button>
            <a href="Lista_cursos.php" class="back">Lista de Cursos
                <i class='bx bx-list-ul'></i>

            </a>
        </form>
    </main>

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/maskFormatter.js"></script>
    <script src="../../js/ocult.js"></script>
</body>

</html>