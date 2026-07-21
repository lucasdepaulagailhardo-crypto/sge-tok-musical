<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}
    include('../../php/conexao.php');

   $sql = "
SELECT 
    Aula.ID_aula,
    Aluno.Nome_aluno,
    Professor.Nome_professor,
    Curso.Nome_curso,
    Aula.Dia_semana,
    Aula.Horario_inicio,
    Aula.Horario_final

FROM Aula

INNER JOIN Aluno
ON Aula.COD_aluno = Aluno.ID_aluno

INNER JOIN Professor
ON Aula.COD_professor = Professor.ID_professor

INNER JOIN Curso
ON Aula.COD_curso = Curso.ID_curso
";


$stmt = $conexao->prepare($sql);
$stmt->execute();

$resultado = $stmt->get_result();



$aulaSelecionada = null;

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sqlInfo = "
    SELECT 
        Aula.ID_aula,
        Aluno.Nome_aluno,
        Professor.Nome_professor,
        Curso.Nome_curso,
        Aula.Dia_semana,
        Aula.Horario_inicio,
        Aula.Horario_final

    FROM Aula

    INNER JOIN Aluno
    ON Aula.COD_aluno = Aluno.ID_aluno

    INNER JOIN Professor
    ON Aula.COD_professor = Professor.ID_professor

    INNER JOIN Curso
    ON Aula.COD_curso = Curso.ID_curso

    WHERE Aula.ID_aula = ?
    ";


    $stmt = $conexao->prepare($sqlInfo);

    $stmt->bind_param("i", $id);

    $stmt->execute();


    $aulaSelecionada = $stmt->get_result()->fetch_assoc();
    }   ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de aulas</title>
   <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
rel='stylesheet'> 
 <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
 <link rel="stylesheet" href="../../styles/lista_aluno_professores.css">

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
            <li><a href="Relatorio.php">Relatórios</a></li>
            <li><a href="Pagamento.php"> Pagamento</a></li>
            <li><a href="../../php/logout.php" onclick="return confirmarSaida();">Sair</a></li>
            <li><a href="Editar_adm.php" class="welcome">Olá, Admin-<?php echo $_SESSION['usuario']; ?></a></li>
        </ul>
    </nav>
               <main>
                <h1>Lista de aulas (Adm)</h1>

                
<?php
if (isset($_SESSION['mensagem'])) {
    echo $_SESSION['mensagem'];
    unset($_SESSION['mensagem']);
}
?>


    <div class="container-students">
        

        <div class="list">

            <h2>  Alunos<i class='bx bx-group'></i></h2>

            <table class="table-students">
                <tbody>
               <?php while($aula = $resultado->fetch_assoc()) { ?>

    <tr class="professor-item <?php echo (isset($_GET['id']) && $_GET['id'] == $aula['ID_aula']) ? 'selecionado' : ''; ?>"
    onclick="window.location='Lista_aulas.php?id=<?php echo $aula['ID_aula']; ?>'">

    <td>
        <?php echo $aula['Nome_aluno']; ?>
    </td>

    </tr>

<?php } ?>
    </tbody>
            </table>

        </div>

        <div class="info">

            <h2>Informações da aula <i class='bx bx-id-card'></i></h2>

            <div class="data">

                     <?php if ($aulaSelecionada) { ?>

<p><strong>Aluno(a):</strong>
<?= $aulaSelecionada['Nome_aluno']; ?>
</p>

<p><strong>Professor(a):</strong>
<?= $aulaSelecionada['Nome_professor']; ?>
</p>

<p><strong>Curso:</strong>
<?= $aulaSelecionada['Nome_curso']; ?>
</p>

<p><strong>Dia:</strong>
<?= $aulaSelecionada['Dia_semana']; ?>
</p>

<p><strong>Horário início:</strong>
<?= $aulaSelecionada['Horario_inicio']; ?>
</p>

<p><strong>Horário final:</strong>
<?= $aulaSelecionada['Horario_final']; ?>
</p>



<?php } else { ?>

<p>Selecione um aluno na lista.</p>

<?php } ?>
            </div>

        </div>

    </div>
    <div class= "btn">
        <a href="Cadastro_aula.php" class="add">Adicionar aula</a>
         <?php if(isset($_GET['id'])) { ?>
        <a href="Editar_aula.php?id=<?php echo $_GET['id']; ?>"class="edit">Editar aula</a>
        <?php } else { ?>
        <a href="#" class="edit" onclick="alert('Selecione um aluno primeiro!'); return false;">
        Editar aula
    </a>
    <?php } ?>

       <?php if(isset($_GET['id'])) { ?>

<a href="../../php/delete_aula.php?id=<?php echo $_GET['id']; ?>" 
class="delete"
onclick="return confirm('Deseja excluir esta aula?');">
Excluir aula
</a>

<?php } else { ?>

<a href="#" class="delete" onclick="alert('Selecione um aluno primeiro!'); return false;">
Excluir aula
</a>

<?php } ?>
        </div>
</main>
    

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/ocult.js"></script>

</body>
</html>