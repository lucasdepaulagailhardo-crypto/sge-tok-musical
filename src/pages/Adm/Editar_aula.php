<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}
    include('../../php/conexao.php');
    $id =$_GET['id'];

    $sql = "SELECT 
Aula.*,
Aluno.Nome_aluno,
Professor.Nome_professor,
Curso.Nome_curso

FROM Aula

INNER JOIN Aluno
ON Aula.COD_aluno = Aluno.ID_aluno

INNER JOIN Professor
ON Aula.COD_professor = Professor.ID_professor

INNER JOIN Curso
ON Aula.COD_curso = Curso.ID_curso

WHERE ID_aula = ?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i",$id);
    $stmt->execute();

    $dadosaula = $stmt->get_result()->fetch_assoc();

    if($_SERVER['REQUEST_METHOD']=='POST'){
       $aluno = htmlspecialchars($_POST['aluno']);
        $professor = htmlspecialchars($_POST['professor']);
        $curso = htmlspecialchars($_POST['curso']);
        $dia = htmlspecialchars($_POST['dia']);
        $inicio = htmlspecialchars($_POST['inicio']);
        $final = htmlspecialchars($_POST['final']);



    $inicioHora = new DateTime($inicio);
    $finalHora = new DateTime($final);

    $duracao = $inicioHora->diff($finalHora);

    $minutos = ($duracao->h * 60) + $duracao->i;


    if($minutos != 50){

        $_SESSION['mensagem'] =
        "<p class='error'>A aula deve ter exatamente 50 minutos!</p>";

        header("Location: Editar_aula.php?id=".$id);
        exit();

    }

        $sql = "UPDATE Aula
        SET COD_aluno = ?,
        COD_professor = ?,
        COD_curso = ?,
        Dia_semana = ?,
        Horario_inicio = ?,
        Horario_final = ?
        WHERE ID_aula = ?";
    
        $stmt = $conexao->prepare($sql);

$stmt->bind_param(
    "iiisssi",
    $aluno,
    $professor,
    $curso,
    $dia,
    $inicio,
    $final,
    $id
);
     if ($stmt->execute()) {

       

        $_SESSION['mensagem'] = "<p class='ok' id='erro_login'>Dados atualizados com sucesso!</p>";

    } else {
   
    $_SESSION['mensagem'] = "<p class='error' id='erro_login'>Erro ao atualizar os dados.</p>";

    }

    header("Location: Lista_aulas.php?id=".$id);
    exit();
    
        }
?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluno</title><link
href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
rel='stylesheet'> 
 <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
<link rel="stylesheet" href="../../styles/aulas.css">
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
            <li><a href="Relatorio.php">Relatórios</a></li>
            <li><a href="Pagamento.php"> Pagamento</a></li>
            <li><a href="../../php/logout.php" onclick="return confirmarSaida();">Sair</a></li>
            <li><a href="Editar_adm.php" class="welcome">Olá, Admin-<?php echo $_SESSION['usuario']; ?></a></li>
        </ul>
    </nav>
   
   
    
     
   
  
    <main class="container">
        <i class='bx bx-edit wrapper'></i>
        <form method="POST">
            <h1>Editar Aulas</h1>
            <h5>Atualize os dados das aulas</h5>
            
            
           <div class="form-grid">
            <div class="input-box">
              <select name="aluno">

<option value="<?= $dadosaula['COD_aluno']; ?>">
<?= $dadosaula['Nome_aluno']; ?>
</option>

</select>
            </div>
                 <div class="input-box">
                    <label class="labels" for="tel"><b>Telefone</b></label>
                <input name="telefone" value="<?php echo $dadosaluno['Telefone_aluno'];?>" type="tel" id="tel" required maxlength="15" pattern="\(\d{2}\)\s\d{5}-\d{4}">
                    <i class='bx bx-phone'></i>
            </div>

            <div class="input-box">
                    <label class="labels" for="date"><b>Data da Matrícula</b></label>
                <input name="datam" value="<?php echo $dadosaluno['Data_matricula'];?>" type="date" id="date"  min="2000-01-01"
                    max="<?= date('Y-m-d') ?>" required>
                    <i class='bx bx-calendar'></i>
            </div>
            <div class="input-box">
                <label class="labels" for="born"><b>Data de Nascimento</b></label>
                <input name="datan" value="<?php echo $dadosaluno['Data_nascimento'];?>" type="date" required id="born" min="1900-01-01" max="<?= date('Y-m-d') ?>">
                <i class='bx bx-calendar'></i>
            </div>
            <div class="input-box">
                    <label class="labels" for="end"><b>Endereço</b></label>
                <input name="endereco" value="<?php echo $dadosaluno['Endereco_aluno'];?>" type="text" id="end" required>
                    <i class='bx bx-map'></i>
            </div>

             <div class="input-box">
                    <label class="labels" for="cpf"><b>CPF</b></label>
                <input name="cpf" value="<?php echo $dadosaluno['Cpf_aluno'];?>" type="text" id="cpf" inputmode="numeric"
                maxlength="14"
                 pattern="\d{3}\.\d{3}\.\d{3}-\d{2}" required>
                   <i class='bx bx-id-card'></i>
            </div>

              <div class="input-box">
                    <label class="labels" for="rg"><b>RG</b></label>
                <input name="rg" value="<?php echo $dadosaluno['RG_aluno'];?>" type="text" id="rg" inputmode="numeric"
                maxlength="14" required>
            
                   <i class='bx bxs-id-card'></i>
            </div>

             <div class="input-box">
                <label class="labels" for="nomer"><b>Nome do Responsável </b></label>
                <input name="responsaveln" value="<?php echo $dadosaluno['Nome_responsavel'];?>" type="text" id="nomer">
                <i class='bx bx-user-circle'></i>
            </div>

            <div class="input-box">
                    <label class="labels" for="telr"><b>Telefone Responsável</b></label>
                <input name="responsavelt" value="<?php echo $dadosaluno['Telefone_responsavel'];?>" type="tel" id="telr">
                    <i class='bx bx-phone'></i>
            </div>
            </div>
        
          
            <button type="submit" class="register wrapper">Salvar 
                <i class='bx bx-save'></i>
            </button>
        
         
        </form>
    </main>
    
    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/maskFormatter.js"></script>
</body>
</html>