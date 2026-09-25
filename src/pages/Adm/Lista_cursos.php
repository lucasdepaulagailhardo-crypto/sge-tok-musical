<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}

$filtroCurso = isset($_GET['curso']) ? trim($_GET['curso']) : '';

include('../../php/conexao.php');

$sql = "SELECT * FROM Curso
        WHERE Status_curso = 'ATIVO'";

$params = [];
$tipo = '';

if (!empty($filtroCurso)) {
    $sql .= " AND Nome_curso LIKE ?";
    $params[] = "%" . $filtroCurso . "%";
    $tipo .= 's';
}

$stmt = $conexao->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($tipo, ...$params);
}
$stmt->execute();

$resultado = $stmt->get_result();

$cursoSelecionado = null;
$temAulaAtiva = false;

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $sqlInfo = "SELECT * FROM Curso 
                WHERE ID_curso = ?";

    $stmt = $conexao->prepare($sqlInfo);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $cursoSelecionado = $stmt->get_result()->fetch_assoc();


    // Verifica se o curso está sendo usado em alguma aula ativa
    if ($cursoSelecionado) {

        $sqlAula = "SELECT COUNT(*) AS total
                    FROM Aula
                    WHERE COD_curso = ?
                    AND Status_aula = 'ATIVO'";

        $stmtAula = $conexao->prepare($sqlAula);
        $stmtAula->bind_param("i", $id);
        $stmtAula->execute();

        $resultadoAula = $stmtAula->get_result();
        $dadosAula = $resultadoAula->fetch_assoc();

        $temAulaAtiva = $dadosAula['total'] > 0;
    }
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
    <main>
        <h1>Lista de Cursos</h1>
        <div class="filtros">

            <form method="GET">

                <input
                    type="text"
                    name="curso"
                    placeholder="Pesquisar curso..."
                    value="<?php echo $_GET['curso'] ?? ''; ?>">

                <button type="submit">

                    <i class='bx bx-search'></i>

                    Pesquisar

                </button>
            </form>
        </div>
        <?php
        if (isset($_SESSION['mensagem'])) {
            echo "<p class='ok' id='erro_login'>" . $_SESSION['mensagem'] . "</p>";
            unset($_SESSION['mensagem']);
        }
        ?>

        <div class="container-courses">


            <div class="list" data-selecionavel data-param-nome="id">


                <table class="table-courses">
                    <thead style="font-size: 24px; font-weight:bold";>
    <tr>
      <th><h3> Curso <i class='bx bx-library'></i></h3></th>
      <th><h3> Valor <i class='bx bx-money'></i></h3></th>
    </tr>
  </thead>
                    <tbody>
                        <?php while ($curso = $resultado->fetch_assoc()) { ?>

                            <tr class="curso-item item-selecionavel <?php echo (isset($_GET['id']) && $_GET['id'] == $curso['ID_curso']) ? 'selecionado' : ''; ?>"
                                data-id="<?php echo $curso['ID_curso']; ?>">

                                <td>
                                    <?php echo $curso['Nome_curso']; ?>
                                </td>

                                <td style="text-align: right;">
                                    R$ <?php echo number_format($curso['Valor_curso'], 2, ",", "."); ?>
                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>
                </table>

            </div>



        </div>
        <div class="btn">
            <a href="Cadastro_curso.php" class="add">Adicionar curso</a>


            <a href="<?php echo isset($_GET['id']) ? 'Editar_curso.php?id=' . $_GET['id'] : '#'; ?>"
                class="edit"
                data-url-template="Editar_curso.php?id={id}"
                <?php echo !isset($_GET['id']) ? "onclick=\"alert('Selecione um curso primeiro!'); return false;\"" : ''; ?>>
                Editar curso
            </a>

      <a href="#"
   class="botao-desativar delete"
   data-url-template="Desativar_curso.php?id={id}"
   onclick="return verificarSelecaoCurso(event);">
    Desativar curso
</a>

        </div>
<script>
        function verificarSelecaoCurso(event) {

    const cursoSelecionado = document.querySelector(
        ".curso-item.selecionado"
    );

    if (!cursoSelecionado) {

        event.preventDefault();

        alert("Selecione um curso primeiro!");

        return false;
    }
  

    // Se tiver selecionado, deixa o select_item.js
    // chamar o modal normalmente.
    return true;
}  
</script>

        <div id="modalDesativarCurso" class="modal-desativar">

    <div class="modal-conteudo">

        <h2>Atenção</h2>

        <p id="mensagemDesativarCurso"></p>

        <div class="botoes-modal">

            <a id="confirmarDesativacaoCurso" href="#">
                Sim, desativar
            </a>

            <button type="button" onclick="fecharModalCurso()">
                Cancelar
            </button>

        </div>

    </div>

</div>

    </main>

   <script>

function abrirModalCurso() {

    const cursoSelecionado = document.querySelector(
        ".curso-item.selecionado"
    );

    if (!cursoSelecionado) {

        alert("Selecione um curso primeiro!");
        return;
    }

    const idCurso = cursoSelecionado.dataset.id;

    // Verifica se esse curso possui aula ativa
    fetch("../../php/verificar_aula_curso.php?id=" + idCurso)
        .then(response => response.json())
        .then(data => {

            const modal = document.getElementById("modalDesativarCurso");
            const mensagem = document.getElementById("mensagemDesativarCurso");
            const confirmar = document.getElementById("confirmarDesativacaoCurso");

            if (data.temAulaAtiva) {

                mensagem.innerHTML =
                    "Este curso está sendo utilizado em uma <strong>aula ativa</strong>.<br><br>" +
                    "Não é possível desativar este curso enquanto ele estiver sendo utilizado.";

                confirmar.style.display = "none";

            } else {

                mensagem.innerHTML =
                    "Deseja realmente desativar este curso?";

                confirmar.style.display = "inline-block";

                confirmar.href =
                    "../../php/delete_curso.php?id=" + idCurso;
            }

            modal.style.display = "flex";
        });
}


function fecharModalCurso() {

    document.getElementById("modalDesativarCurso").style.display = "none";
}

</script>

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/ocult.js"></script>
    <script src="../../js/select_item.js"></script>

</body>

</html>