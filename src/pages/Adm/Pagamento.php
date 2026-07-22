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
    <title>Registro de Pagamento</title>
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
            <li><a href="Editar_adm.php" class="welcome">Olá, Admin-<?php echo $_SESSION['usuario']; ?></a></li>
        </ul>
    </nav>

    <main class="payment-page">

        <div class="payment">
            <i class='bx bxs-receipt'></i>
            <h1>Registro de Pagamento</h1>
            <p>Preencha os dados abaixo para confirmar o pagamento do aluno</p>
        </div>

        <form class="payment-form">

            <div class="form-left">
                <h3><i class='bx bx-user'></i> Aluno</h3>
                <div class="input-box">
                    <select name="aluno" id="aluno" required>
                        <option value="">Selecione o aluno</option>
                        <option value="aluno1">Aluno 1</option>
                        <option value="aluno2">Aluno 2</option>
                        <option value="aluno3">Aluno 3</option>
                    </select>
                    <i class='bx bx-chevron-down'></i>
                </div>
            </div>

            <div class="form-right">
                <h3><i class='bx bx-money'></i> Valor</h3>
                <div class="input-box">
                    <input placeholder="R$ 0,00" type="text" id="valor" inputmode="decimal" required>
                    <i class='bx bx-money'></i>
                </div>
            

           
                <h3><i class='bx bx-calendar'></i> Referência</h3>
                <div class="input-box">
                    <input type="date" id="referencia" required>
                    <i class='bx bx-calendar'></i>
                </div>
           

            
                <h3><i class='bx bx-calendar-check'></i> Data do Pagamento</h3>
                <div class="input-box">
                    <input type="date" id="dataPagamento" required>
                    <i class='bx bx-calendar-check'></i>
                </div>
            

           
                <h3><i class='bx bx-calendar-exclamation'></i> Vencimento</h3>
                <div class="input-box">
                    <input type="date" id="vencimento" required>
                    <i class='bx bx-calendar-exclamation'></i>
                </div>
            
        </div>

            <div class="payment-actions">
                <button type="submit" class="register">
                    <i class='bx bx-check-circle'></i>
                    Confirmar Pagamento
                </button>
                <button type="button" class="back">
                    <i class='bx bx-eraser'></i>
                    Limpar Campos
                </button>
                
            </div>

        </form>

    </main>
    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>

</body>
</html>