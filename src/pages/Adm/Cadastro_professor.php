<?php
session_start();

$inf = $_SESSION['dados_professor'] ?? [];

unset($_SESSION['dados_professor']);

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
    <title>Cadastro de Professor</title>
    <link
        href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
        rel='stylesheet'>
    <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
    <link rel="stylesheet" href="../../styles/Tok.css">
    <link rel="stylesheet" href="../../styles/professor.css">




</head>

<body>
    <?php
    include('../../php/conexao.php');


        //htmlspecialchars é usado para o html não interpretar caracteres especiais como código

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $professor = htmlspecialchars($_POST['professor']);
        $telefone = htmlspecialchars($_POST['telefone']);
        $email = htmlspecialchars($_POST['email']);

        // Criptografa a senha informada pelo usuário antes de salvá-la no banco de dados.
        $senha = password_hash(htmlspecialchars($_POST['senha']), PASSWORD_DEFAULT);


// Define o tipo de usuário como ADM se o campo "tipo" foi enviado; caso contrário, define como PROF.

        if (isset($_POST['tipo'])) {
            $tipo = "ADM";
        } else {
            $tipo = "PROF";
        }

        // Consulta no banco se já existe um professor com o e-mail informado e verifica seu ID e status

        $sql = "SELECT ID_professor, Status_professor FROM Professor WHERE Email_professor = ?";
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {

            $dados = $resultado->fetch_assoc();
    //Se o email já existir e o professor estiver inativo ele reativa, senão erro
            if ($dados['Status_professor'] == 'INATIVO') {

                $sql = "UPDATE Professor
                SET Nome_professor = ?,
                    Telefone_professor = ?,
                    Email_professor = ?,
                    Senha_professor = ?,
                    Tipo_professor = ?,
                    Status_professor = 'ATIVO'
                WHERE ID_professor = ?";

                $stmt = $conexao->prepare($sql);
                $stmt->bind_param(
                    "sssssi",
                    $professor,
                    $telefone,
                    $email,
                    $senha,
                    $tipo,
                    $dados['ID_professor']
                );

                $stmt->execute();

                $_SESSION['mensagem'] = "<p class='ok' id='erro_login'>Professor reativado com sucesso!</p>";
                header("Location: Cadastro_professor.php");
                exit();
            } else {
                $_SESSION['dados_professor'] = $_POST;

                $_SESSION['mensagem'] = "<p class='error' id='erro_login'>Este e-mail já está cadastrado!</p>";
                header("Location: Cadastro_professor.php");
                exit();
            }
        }

    //Cadastra o professor
        $sql = "INSERT INTO Professor (Nome_professor,Telefone_professor,Email_professor,Senha_professor,Tipo_professor,Status_professor)
        VALUES (?, ?, ?, ?, ?,?)";
        $status = 'ATIVO';

        $stmt = $conexao->prepare($sql);

        $stmt->bind_param(
            "ssssss",
            $professor,
            $telefone,
            $email,
            $senha,
            $tipo,
            $status
        );

        if ($stmt->execute()) {

            $_SESSION['mensagem'] = "<p class='ok' id='erro_login'>Cadastro realizado com sucesso!</p>";
        } else {
            $_SESSION['dados_professor'] = $_POST;

            $_SESSION['mensagem'] = "<p class='error' id='erro_login'>Erro ao cadastrar professor: " . $conexao->error . "</p>";
        }

        header("Location: Cadastro_professor.php");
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
        <i class='bx bx-briefcase wrapper'></i>
        <form method="POST">
            <h1>Cadastro de Professor</h1>
            <h5>Preencha os dados do professor</h5>

            <?php
            if (isset($_SESSION['mensagem'])) {
                echo $_SESSION['mensagem'];
                unset($_SESSION['mensagem']);
            }
            ?>

            <div class="input-box">
                <label class="labels" for="nome"><b>Nome do professor </b></label>
                <input placeholder="Digite o nome completo do professor" type="text" id="nome" name="professor"
                    value="<?= htmlspecialchars($inf['professor'] ?? '') ?>" required pattern="[A-Za-zÀ-ÿ\s]+">
                <i class='bx bx-edit-alt'></i>
            </div>

            <div class="input-box">
                <label class="labels" for="tel"><b>Telefone</b></label>
                <input placeholder="(11) 99999-9999" type="tel" id="tel" name="telefone"
                    value="<?= htmlspecialchars($inf['telefone'] ?? '') ?>" required maxlength="15" pattern="\(\d{2}\)\s\d{5}-\d{4}">
                <i class='bx bx-phone'></i>
            </div>
            <div class="input-box">
                <label class="labels" for="email"><b>Email </b></label>
                <input placeholder="Digite seu email" type="email" id="email" name="email"
                    value="<?= htmlspecialchars($inf['email'] ?? '') ?>" required>
                <i class="bx bx-envelope"></i>
            </div>
            <div class="input-box">
                <label class="labels" for="senha"><b>Senha</b></label>
                <input placeholder="Digite sua senha" type="password" id="senha" name="senha"
                    value="<?= htmlspecialchars($inf['senha'] ?? '') ?>" required minlength="6">
                <i class="bx bx-lock-alt"></i>
                <i class="bx bx-hide toggle-senha" onclick="alternarSenha('senha', this)"></i>
            </div>

            <div class="checkbox">
                <label class="labels"><b>Habilitar como administrador</b></label>
                <input type="checkbox" id="adm" name="tipo" <?= isset($inf['tipo']) && $inf['tipo'] === 'ADM' ? 'checked' : '' ?>>
            </div>



            <button type="submit" class="register wrapper">Registrar
                <i class='bx bx-save'></i>
            </button>
            <a href="Lista_professores.php" class="back">Lista de Professores
                <i class='bx bx-list-ul'></i>
            </a>

        </form>
    </main>

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/ocult.js"></script>
    <script src="../../js/maskFormatter.js"></script>
    <script src="../../js/password.js"></script>
</body>

</html>