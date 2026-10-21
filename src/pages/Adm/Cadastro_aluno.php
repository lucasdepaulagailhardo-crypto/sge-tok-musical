<?php
//Iniciando a sessão e salvando os dados do aluno
session_start();
$dados = $_SESSION['dados_aluno'] ?? [];

unset($_SESSION['dados_aluno']);

// Verifica se o usuário está logado; caso contrário, redireciona para o login
if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}

// Validação do CPF
function validarCpf(string $cpf): bool
{
    $cpf = preg_replace('/\D/', '', $cpf);
 
    if (strlen($cpf) != 11) {
        return false;
    }
 
    if (preg_match('/^(\d)\1{10}$/', $cpf)) {
        return false;
    }
 
    for ($t = 9; $t < 11; $t++) {
        $soma = 0;
        for ($c = 0; $c < $t; $c++) {
            $soma += ((int) $cpf[$c]) * (($t + 1) - $c);
        }
        $digito = ((10 * $soma) % 11) % 10;
        if ((int) $cpf[$t] !== $digito) {
            return false;
        }
    }
 
    return true;
}
 
// Validação do RG
function validarRg(string $rg): bool
{
    $numeros = preg_replace('/\D/', '', substr($rg, 0, -1));
    if (preg_match('/^(\d)\1{7}$/', $numeros)) {
        return false;
    }
 
    return true;
}
?>

<!DOCTYPE html>

<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluno</title>
    <link
        href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
        rel='stylesheet'>
    <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
    <link rel="stylesheet" href="../../styles/Tok.css">
    <link rel="stylesheet" href="../../styles/aluno.css">




</head>

<body>

    <?php

    include('../../php/conexao.php');

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {


    //Iniciando variáveis
        $aluno = htmlspecialchars($_POST['aluno']);
        $telefone = htmlspecialchars($_POST['telefone']);
        $cpf = htmlspecialchars($_POST['cpf']);
        $cep = htmlspecialchars($_POST['cep']);
        $rua = htmlspecialchars($_POST['rua']);
        $bairro = htmlspecialchars($_POST['bairro']);
        $cidade = htmlspecialchars($_POST['cidade']);
        $rg = htmlspecialchars($_POST['rg']);
        $datam = htmlspecialchars($_POST['datam']);
        $datan = htmlspecialchars($_POST['datan']);
        $responsaveln = htmlspecialchars($_POST['responsaveln']);
        $responsavelt = htmlspecialchars($_POST['responsavelt']);

        if (!validarCpf($cpf)) {
            $_SESSION['dados_aluno'] = $_POST;
 
            $_SESSION['mensagem'] = "<p class='error' id='erro_login'>CPF inválido!</p>";
            header("Location: Cadastro_aluno.php");
            exit();
        }
 
        if (!validarRg($rg)) {
            $_SESSION['dados_aluno'] = $_POST;
 
            $_SESSION['mensagem'] = "<p class='error' id='erro_login'>RG inválido!</p>";
            header("Location: Cadastro_aluno.php");
            exit();
        }

        $dataMatricula = new DateTime($datam);
        $dataNascimento = new DateTime($datan);

 //Se a data matricula for menor que o nascimento da erro
        if ($dataMatricula < $dataNascimento) {
        //Salva os dados do aluno para não perder os dados ao recarregar paginas
            $_SESSION['dados_aluno'] = $_POST;

            $_SESSION['mensagem'] = "<p class='error' id='erro_login'>A data da matrícula não pode ser anterior à data de nascimento!</p>";
            header("Location: Cadastro_aluno.php");
            exit();
        }

    //calcula quantos anos a pessoa tinha na data da matrícula
   
        $idade = $dataNascimento->diff($dataMatricula)->y;

    //Se o aluno for menor de idade e não tiver os dados dos responsáveis cadastrados dá erro
        if ($idade < 18 && $responsaveln == null || $idade < 18 && $responsavelt == null) {
            $_SESSION['dados_aluno'] = $_POST;

            $_SESSION['mensagem'] = "<p class='error' id='erro_login'>Menores de idade precisam ter os dados dos responsaveis preenchidos!</p>";
            header("Location: Cadastro_aluno.php");
            exit();
        }
    //Se o aluno tiver a idade menor que 5 da erro
        if ($idade < 5) {
            $_SESSION['dados_aluno'] = $_POST;
            
            $_SESSION['mensagem'] = "<p class='error' id='erro_login'>O aluno deve ter pelo menos 5 anos para fazer a matrícula</p>";
            header("Location: Cadastro_aluno.php");
            exit();
        }
    //Verifica de o RG e o CPF já existem no banco
    if($rg == null){
        $sql = "SELECT ID_aluno, Status_aluno FROM Aluno WHERE Cpf_aluno = ?";
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("s", $cpf);    
    
    }else{
        $sql = "SELECT ID_aluno, Status_aluno FROM Aluno WHERE RG_aluno = ? OR Cpf_aluno = ?";
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("ss", $rg, $cpf);
    }
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {

            $dado = $resultado->fetch_assoc();

            if ($dado['Status_aluno'] == 'INATIVO') {

                $sql = "UPDATE Aluno
                SET Nome_aluno = ?,
                    Telefone_aluno = ?,
                    RG_aluno = ?,
                    Status_aluno = 'ATIVO',
                    Cpf_aluno = ?,
                    Cep_aluno = ?,
                    Rua_aluno = ?,
                    Bairro_aluno = ?,
                    Cidade_aluno = ?,
                    Data_matricula = ?,
                    Data_nascimento = ?,
                    Telefone_responsavel = ?,
                    Nome_responsavel = ?
                WHERE ID_aluno = ?";

                $stmt = $conexao->prepare($sql);
                $stmt->bind_param(
                    "ssssssssssssi",
                    $aluno,
                    $telefone,
                    $rg,
                    $cpf,
                    $cep,
                    $rua,
                    $bairro,
                    $cidade,
                    $datam,
                    $datan,
                    $responsavelt,
                    $responsaveln,
                    $dado['ID_aluno']
                );

                $stmt->execute();

                $_SESSION['mensagem'] = "<p class='ok' id='erro_login'>Aluno reativado com sucesso!</p>";
                header("Location: Cadastro_aluno.php");
                exit();
            } else {
                $_SESSION['dados_aluno'] = $_POST;
                $_SESSION['mensagem'] = "<p class='error' id='erro_login'>Já existe um aluno com este RG ou CPF.</p>";
                header("Location: Cadastro_aluno.php");
                exit();
            }
        }

        //Cadastra aluno
        $sql = "INSERT INTO Aluno (Nome_aluno,Telefone_aluno,RG_aluno,Status_aluno,Cpf_aluno,Cep_aluno,Rua_aluno,Bairro_aluno,Cidade_aluno,Data_matricula,Data_nascimento,Telefone_responsavel,Nome_responsavel)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $status = "ATIVO";

        $stmt = $conexao->prepare($sql);

        $stmt->bind_param(
            "sssssssssssss",
            $aluno,
            $telefone,
            $rg,
            $status,
            $cpf,
            $cep,
            $rua,
            $bairro,
            $cidade,
            $datam,
            $datan,
            $responsavelt,
            $responsaveln
        );


        try {
            $stmt->execute();
            $_SESSION['mensagem'] = "<p class='ok' id='erro_login'>Cadastro realizado com sucesso!</p>";
        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() == 1062) {
                $_SESSION['dados_aluno'] = $_POST;
                $_SESSION['mensagem'] = "<p class='error' id='erro_login'>RG ou CPF já cadastrado!</p>";
            } else {
                $_SESSION['dados_aluno'] = $_POST;
                $_SESSION['mensagem'] = "<p class='error' id='erro_login'>Erro: " . $e->getMessage() . "</p>";
            }
        }

        header("Location: Cadastro_aluno.php");
        exit();
    }

    ?>
   <!-- Este menu <nav> foi baseado e adaptado a partir de um vídeo do YouTube. -->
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
        <i class='bx bx-user-plus wrapper'></i>
        <form method="POST">
            <h1>Cadastro de Aluno</h1>
            <h5>Preencha os dados do alunos</h5>

            <?php
            if (isset($_SESSION['mensagem'])) {
                echo $_SESSION['mensagem'];
                unset($_SESSION['mensagem']);
            }
            ?>

        
            <div class="form-grid">
                <div class="input-box">
                    <label class="labels" for="nome"><b>Nome do aluno </b></label>

                    <input placeholder="Digite o nome completo do aluno" type="text" id="nome" name="aluno"
                        value="<?= htmlspecialchars($dados['aluno'] ?? '') ?>" required pattern="[A-Za-zÀ-ÿ\s]+">

                    <i class='bx bx-edit-alt'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="tel"><b>Telefone</b></label>
                    <input placeholder="(11) 99999-9999" type="tel" id="tel" name="telefone" value="<?= htmlspecialchars($dados['telefone'] ?? '') ?>" required maxlength="15" pattern="\(\d{2}\)\s\d{5}-\d{4}">
                    <i class='bx bx-phone'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="date"><b>Data da Matrícula</b></label>
                    <input placeholder="dd/mm/aaaa" type="date" id="date" value="<?= htmlspecialchars($dados['datam'] ?? '') ?>" name="datam" min="2000-01-01"
                        max="<?= date('Y-m-d') ?>" required>
                    <i class='bx bx-calendar'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="born"><b>Data de Nascimento</b></label>
                    <input placeholder="dd/mm/aaaa" type="date" id="born" name="datan" min="1900-01-01" max="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($dados['datan'] ?? '') ?>" required>
                    <i class='bx bx-calendar'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="cep"><b>CEP</b></label>
                    <input placeholder="Digite o CEP do endereço do aluno" type="text" name="cep" id="cep" value="<?= htmlspecialchars($dados['cep'] ?? '') ?>" inputmode="numeric"
                        maxlength="9"
                        pattern="\d{5}-\d{3}" required>
                    <i class='bx bx-id-card'></i>
                </div>
                
                <div class="input-box">
                    <label class="labels" for="rua"><b>Rua</b></label>
                    <input placeholder="Digite o nome da rua que o aluno mora" type="text" id="rua" value="<?= htmlspecialchars($dados['rua'] ?? '') ?>" name="rua" required>
                    <i class='bx bx-map'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="bairro"><b>Bairro</b></label>
                    <input placeholder="Digite o nome do bairro que o aluno mora" type="text" id="bairro" value="<?= htmlspecialchars($dados['bairro'] ?? '') ?>" name="bairro" required>
                    <i class='bx bx-map'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="cidade"><b>Cidade</b></label>
                    <input placeholder="Digite o nome da cidade que o aluno mora" type="text" id="cidade" value="<?= htmlspecialchars($dados['cidade'] ?? '') ?>" name="cidade" required>
                    <i class='bx bx-map'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="cpf"><b>CPF</b></label>
                    <input placeholder="Digite o CPF do aluno" type="text" name="cpf" id="cpf" value="<?= htmlspecialchars($dados['cpf'] ?? '') ?>" inputmode="numeric"
                        maxlength="14"
                        pattern="\d{3}\.\d{3}\.\d{3}-\d{2}" required>
                    <i class='bx bx-id-card'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="rg"><b>RG</b></label>
                    <input placeholder="Digite o RG do aluno" type="text" name="rg" id="rg" value="<?= htmlspecialchars($dados['rg'] ?? '') ?>" inputmode="numeric"
                        maxlength="14" pattern="\d{2}\.\d{3}\.\d{3}-[0-9Xx]">

                    <i class='bx bxs-id-card'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="nomer"><b>Nome do Responsável </b></label>
                    <input placeholder="Digite o nome completo do responsável" type="text" id="nomer" name="responsaveln" value="<?= htmlspecialchars($dados['responsaveln'] ?? '') ?>" pattern="[A-Za-zÀ-ÿ\s]+">
                    <i class='bx bx-user-circle'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="telr"><b>Telefone do Responsável</b></label>
                    <input placeholder="(11) 99999-9999" type="tel" id="telr" name="responsavelt" value="<?= htmlspecialchars($dados['responsavelt'] ?? '') ?>" maxlength="15" pattern="\(\d{2}\)\s\d{5}-\d{4}">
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

    <script src="https://code.jquery.com/jquery-4.0.0.min.js" integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao=" crossorigin="anonymous"></script>
    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/ocult.js"></script>
    <script src="../../js/maskFormatter.js"></script>
    <script src="../../js/api-cep.js"></script>

    <script>
  function verificacaoIdade() {
    const campoDataNascimento = document.getElementById("born");
    const campoNomeResponsavel = document.getElementById("nomer");
    const campoTelefoneResponsavel = document.getElementById("telr");

    const dataNascimento = new Date(campoDataNascimento.value);
    if (isNaN(dataNascimento.getTime())) return;

    const hoje = new Date();
    let idade = hoje.getFullYear() - dataNascimento.getFullYear();
    const mes = hoje.getMonth() - dataNascimento.getMonth();

    if (mes < 0 || (mes === 0 && hoje.getDate() < dataNascimento.getDate())) {
      idade--;
    }

    if (idade < 18) {
      campoNomeResponsavel.required = true;
      campoTelefoneResponsavel.required = true;
    } else {
      campoNomeResponsavel.required = false;
      campoTelefoneResponsavel.required = false;
    }
  }

  document.addEventListener("DOMContentLoaded", function() {
    const campoDataNascimento = document.getElementById("born");

    verificacaoIdade();

    if (campoDataNascimento) {
      campoDataNascimento.addEventListener("change", verificacaoIdade);
    }
  });
</script>
    
</body>

</html>