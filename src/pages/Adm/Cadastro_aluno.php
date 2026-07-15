<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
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
<link rel="stylesheet" href="../../styles/aluno.css">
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
        <i class='bx bx-user-plus wrapper'></i>
        <form>
            <h1>Cadastro de Aluno</h1>
            <h5>Preencha os dados do alunos</h5>
            
            
           <div class="form-grid">
            <div class="input-box">
                <label class="labels" for="nome"><b>Nome do aluno </b></label>
                <input placeholder="Digite o nome completo do aluno" type="text" id="nome" required>
                <i class='bx bx-edit-alt'></i>
            </div>
                 <div class="input-box">
                    <label class="labels" for="tel"><b>Telefone</b></label>
                <input placeholder="(11) 99999-9999" type="tel" id="tel" required>
                    <i class='bx bx-phone'></i>
            </div>

            <div class="input-box">
                    <label class="labels" for="date"><b>Data da Matrícula</b></label>
                <input placeholder="dd/mm/aaaa" type="date" id="date" required>
                    <i class='bx bx-calendar'></i>
            </div>
            <div class="input-box">
                <label class="labels" for="born"><b>Data de Nascimento</b></label>
                <input placeholder="dd/mm/aaaa" type="date" id="born">
                <i class='bx bx-calendar'></i>
            </div>
            <div class="input-box">
                    <label class="labels" for="end"><b>Endereço</b></label>
                <input placeholder="Digite o endereço do aluno" type="text" id="end" required>
                    <i class='bx bx-map'></i>
            </div>

             <div class="input-box">
                    <label class="labels" for="cpf"><b>CPF</b></label>
                <input placeholder="Digite o CPF do aluno" type="text" id="cpf" inputmode="numeric"
                maxlength="14"
                 pattern="\d{3}\.\d{3}\.\d{3}-\d{2}" required>
                   <i class='bx bx-id-card'></i>
            </div>

              <div class="input-box">
                    <label class="labels" for="rg"><b>RG</b></label>
                <input placeholder="Digite o RG do aluno" type="text" id="rg" inputmode="numeric"
                maxlength="14" required>
            
                   <i class='bx bxs-id-card'></i>
            </div>

             <div class="input-box">
                <label class="labels" for="nomer"><b>Nome do Responsável </b></label>
                <input placeholder="Digite o nome completo do responsável" type="text" id="nomer">
                <i class='bx bx-user-circle'></i>
            </div>

            <div class="input-box">
                    <label class="labels" for="telr"><b>Telefone Responsável</b></label>
                <input placeholder="(11) 99999-9999" type="tel" id="telr">
                    <i class='bx bx-phone'></i>
            </div>
            </div>
        
          
            <button type="submit" class="register wrapper">Registrar Aluno
                <i class='bx bx-save'></i>
            </button>
             <a href="Lista_alunos.php" class="back ">Lista de Alunos
                <i class='bx bx-list-ul'></i>
             
            </a>
         
        </form>
    </main>
    
    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
</body>

</html>