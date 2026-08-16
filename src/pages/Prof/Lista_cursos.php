<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}

include('../../php/conexao.php');

$sql = "SELECT * FROM Curso
        WHERE Status_curso = 'ATIVO'";


$stmt = $conexao->prepare($sql);
$stmt->execute();

$resultado = $stmt->get_result();

$cursoSelecionado = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sqlInfo = "SELECT * FROM Curso WHERE ID_curso = ?";
    $stmt = $conexao->prepare($sqlInfo);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $cursoSelecionado = $stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de cursos</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
        rel='stylesheet'>
    <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
    <link rel="stylesheet" href="../../styles/lista_curso.css">

    <link rel="stylesheet" href="../../styles/Tok.css">
</head>

<body>


    <nav>
        <a class="logo" href="Dashboard_professor.php">T<span class="orange">o</span>k Musical</a>
        <div class="mobile-menu">
            <div class="line1"></div>
            <div class="line2"></div>
            <div class="line3"></div>
            <div class="line4"></div>
        </div>

        <ul class="nav-list">
            <li><a href="Dashboard_professor.php">Início</a></li>
            <li><a href="Cadastro_aluno.php">Cadastrar Aluno</a></li>
            <li><a href="Cadastro_aula.php">Cadastrar Aula</a></li>
            <li><a href="Relatorio_professor.php">Relatórios</a></li>
            <li><a href="Pagamento.php"> Pagamento</a></li>
            <li><a href="../../php/logout.php" onclick="return confirmarSaida();">Sair</a></li>
            <li><a href="Editar_professor.php" class="welcome">Olá, Prof-<?php echo nomeExibido($_SESSION['usuario']); ?></a></li>
        </ul>
    </nav>
    <main>
        <h1>Lista de Cursos</h1>

        <?php
        if (isset($_SESSION['mensagem'])) {
            echo "<p class='ok' id='erro_login'>" . $_SESSION['mensagem'] . "</p>";
            unset($_SESSION['mensagem']);
        }
        ?>

        <div class="container-courses">


            <div class="list">


                <h2> Cursos <i class='bx bx-library'></i></h2>

                <table class="table-courses">
                    <tbody>
                        <?php while ($curso = $resultado->fetch_assoc()) { ?>

                            <tr class="curso-item <?php echo (isset($_GET['id']) && $_GET['id'] == $curso['ID_curso']) ? 'selecionado' : ''; ?>"
                                onclick="window.location='Lista_cursos.php?id=<?php echo $curso['ID_curso']; ?>'">

                                <td>
                                    <?php echo $curso['Nome_curso']; ?>
                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>
                </table>

            </div>



        </div>

    </main>


    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/ocult.js"></script>

</body>

</html>