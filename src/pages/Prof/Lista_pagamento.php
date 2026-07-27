<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}

include('../../php/conexao.php');

$sql = "SELECT
    Pagamento.ID_pagamento,
    Pagamento.Valor,
    Pagamento.Mes_referencia,
    Pagamento.Data_pagamento,
    Pagamento.Data_vencimento,
    Curso.Nome_curso,
    Aluno.Nome_aluno
FROM Pagamento

INNER JOIN Aula
    ON Pagamento.COD_aula = Aula.ID_aula

INNER JOIN Aluno
    ON Aula.COD_aluno = Aluno.ID_aluno

INNER JOIN Curso
    ON Aula.COD_curso = Curso.ID_curso

ORDER BY Pagamento.Mes_referencia DESC,
         Aluno.Nome_aluno;";

$stmt = $conexao->prepare($sql);
$stmt->execute();

$resultado = $stmt->get_result();

$pagamentoSelecionado = null;

if (isset($_GET['id'])) {

    $id = $_GET['id'];




    $sqlInfo = "SELECT
    Pagamento.*,
    Curso.Nome_curso,
    Aluno.Nome_aluno
FROM Pagamento

INNER JOIN Aula
    ON Pagamento.COD_aula = Aula.ID_aula

INNER JOIN Aluno
    ON Aula.COD_aluno = Aluno.ID_aluno

INNER JOIN Curso
    ON Aula.COD_curso = Curso.ID_curso

WHERE Pagamento.ID_pagamento = ?";

    $stmt = $conexao->prepare($sqlInfo);
   $stmt->bind_param("i", $id);
    $stmt->execute();

    $pagamentoSelecionado = $stmt->get_result()->fetch_assoc();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de pagamentos</title>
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
            <li><a href="Pagamento.php"> Pagamento</a></li>
            <li><a href="../../php/logout.php" onclick="return confirmarSaida();">Sair</a></li>
            <li><a href="Editar_adm.php" class="welcome">Olá, Admin-<?php echo $_SESSION['usuario']; ?></a></li>
        </ul>
    </nav>
               <main>
                <h1>Lista de pagamentos </h1>

<?php

if (isset($_SESSION['mensagem'])) {
    echo $_SESSION['mensagem'];
    unset($_SESSION['mensagem']);
}
?>

    <div class="container-students">
        

        <div class="list">

            <h2>  Aulas <i class='bx bx-group'></i></h2>

            <table class="table-students">
    <tbody>
    <?php while($pagamento = $resultado->fetch_assoc()) {?>

    <tr class="professor-item <?php echo (isset($_GET['id']) && $_GET['id'] == $pagamento['ID_pagamento']) ? 'selecionado' : ''; ?>"
    onclick="window.location='Lista_pagamento.php?id=<?php echo $pagamento['ID_pagamento']; ?>'">

    <td>
        <strong><?= $pagamento['Nome_aluno']; ?></strong><br>
<?= $pagamento['Nome_curso']; ?><br>
<?= date("m/Y", strtotime($pagamento['Mes_referencia']."-01")); ?>
    </td>

    </tr>

<?php } ?>
    </tbody>
            </table>

        </div>

        <div class="info">

            <h2>Informações do pagamento <i class='bx bx-id-card'></i></h2>

            <div class="data">

               <?php if ($pagamentoSelecionado) { ?>

<p>
<strong>Aluno:</strong>
<?= $pagamentoSelecionado['Nome_aluno']; ?>
</p>

<p>
<strong>Curso:</strong>
<?= $pagamentoSelecionado['Nome_curso']; ?>
</p>

<p>
<strong>Valor:</strong>
R$ <?= number_format($pagamentoSelecionado['Valor'],2,",","."); ?>
</p>

<p>
<strong>Referência:</strong>
<?= date("m/Y", strtotime($pagamentoSelecionado['Mes_referencia']."-01")); ?>
</p>

<p>
<strong>Vencimento:</strong>
<?= date("d/m/Y", strtotime($pagamentoSelecionado['Data_vencimento'])); ?>
</p>

<p>
<strong>Pagamento:</strong>
<?= date("d/m/Y", strtotime($pagamentoSelecionado['Data_pagamento'])); ?>
</p>

<?php } else { ?>

<p>Selecione um pagamento.</p>

<?php } ?>
               
               
                
            </div>

        </div>

    </div>
    <div class= "btn">
        <a href="Pagamento.php" class="add">Novo pagamento</a>
        <?php if(isset($_GET['id'])) { ?>

    <a href="Editar_pagamento.php?id=<?php echo $_GET['id']; ?>" class="edit">
        Editar pagamento
    </a>

    <?php } else { ?>

    <a href="#" class="edit" onclick="alert('Selecione um pagamento primeiro!'); return false;">
        Editar pagamento
    </a>

    <?php } ?>

       <?php if(isset($_GET['id'])) { ?>

<a href="../../php/delete_pagamento.php?id=<?php echo $_GET['id']; ?>" 
class="delete"
onclick="return confirm('Deseja cancelar este pagamento?');">
Cancelar pagamento
</a>

<?php } else { ?>

<a href="#" class="delete" onclick="alert('Selecione um pagamento primeiro!'); return false;">
Cancelar pagamento
</a>

<?php } ?>
        </div>
</main>
    

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/ocult.js"></script>

</body>
</html>