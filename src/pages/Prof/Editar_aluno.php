<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}
include('../../php/conexao.php');
$id = $_GET['id'];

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
 
function validarRg(string $rg): bool
{

    $numeros = preg_replace('/\D/', '', substr($rg, 0, -1));
    if (preg_match('/^(\d)\1{7}$/', $numeros)) {
        return false;
    }
 
    return true;
}

$sql = "SELECT * FROM Aluno WHERE ID_aluno = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$dadosaluno = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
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
     
 
        $_SESSION['mensagem'] = "<p class='error' id='erro_login'>CPF inválido!</p>";
        header("Location: Lista_aluno_professor.php?id=" . $id);
        exit();
    }
 
    if (!validarRg($rg)) {
        
 
        $_SESSION['mensagem'] = "<p class='error' id='erro_login'>RG inválido!</p>";
        header("Location: Lista_aluno_professor.php?id=" . $id);
        exit();
    }

    $dataMatricula = new DateTime($datam);
    $dataNascimento = new DateTime($datan);


    if ($dataMatricula < $dataNascimento) {
        $_SESSION['mensagem'] = "<p class='error' id='erro_login'>A data da matrícula não pode ser anterior à data de nascimento.</p>";
        header("Location: Lista_aluno_professor.php?id=" . $id);
        exit();
    }


    $idade = $dataNascimento->diff($dataMatricula)->y;

    if ($idade < 18 && $responsaveln == null || $idade < 18 && $responsavelt == null) {
        $_SESSION['mensagem'] = "<p class='error' id='erro_login'>Menores de idade precisam ter os dados dos responsaveis preenchidos!</p>";
        header("Location: Lista_aluno_professor.php?id=" . $id);
        exit();
    }

    if ($idade < 5) {
        $_SESSION['mensagem'] = "<p class='error' id='erro_login'>O aluno deve ter pelo menos 5 anos para fazer a matrícula.</p>";
        header("Location: Lista_aluno_professor.php?id=" . $id);
        exit();
    }

    $sql = "UPDATE Aluno
        SET Nome_aluno = ?,
        Telefone_aluno = ?,
        RG_aluno = ?,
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
        $id
    );

    try {
        $stmt->execute();

        $_SESSION['mensagem'] =
            "<p class='ok' id='erro_login'>Dados atualizados com sucesso!</p>";
        header("Location: Lista_aluno_professor.php?id=" . $id);
        exit();
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            $_SESSION['mensagem'] =
                "<p class='error' id='erro_login'>
                    RG ou CPF já cadastrado!
                </p>";
        } else {
            $_SESSION['mensagem'] =
                "<p class='error' id='erro_login'>
                    Erro ao atualizar os dados.
                </p>";
        }

        header("Location: Lista_alunos.php?id=" . $id);
        exit();
    }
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
    <link rel="stylesheet" href="../../styles/aluno.css">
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






    <main class="container">
        <i class='bx bx-edit wrapper'></i>
        <form method="POST">
            <h1>Editar Aluno</h1>
            <h5>Atualize os dados do aluno</h5>

        <?php
        if (isset($_SESSION['mensagem'])) {
            echo $_SESSION['mensagem'];
            unset($_SESSION['mensagem']);
        }
        ?>
            


            <div class="form-grid">
                <div class="input-box">
                    <label class="labels" for="nome"><b>Nome do aluno </b></label>
                    <input name="aluno" value="<?php echo $dadosaluno['Nome_aluno']; ?>" type="text" id="nome" required pattern="[A-Za-zÀ-ÿ\s]+">
                    <i class='bx bx-edit-alt'></i>
                </div>
                <div class="input-box">
                    <label class="labels" for="tel"><b>Telefone</b></label>
                    <input name="telefone" value="<?php echo $dadosaluno['Telefone_aluno']; ?>" type="tel" id="tel" required maxlength="15" pattern="\(\d{2}\)\s\d{5}-\d{4}">
                    <i class='bx bx-phone'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="date"><b>Data da Matrícula</b></label>
                    <input name="datam" value="<?php echo $dadosaluno['Data_matricula']; ?>" type="date" id="date" min="2000-01-01"
                        max="<?= date('Y-m-d') ?>" required>
                    <i class='bx bx-calendar'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="born"><b>Data de Nascimento</b></label>
                    <input name="datan" value="<?php echo $dadosaluno['Data_nascimento']; ?>" type="date" required id="born" min="1900-01-01" max="<?= date('Y-m-d') ?>">
                    <i class='bx bx-calendar'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="cep"><b>CEP</b></label>
                    <input placeholder="Digite o CEP do endereço do aluno" type="text" name="cep" id="cep" value="<?php echo $dadosaluno['Cep_aluno']; ?>" inputmode="numeric"
                        maxlength="9"
                        pattern="\d{5}-\d{3}" required>
                    <i class='bx bx-id-card'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="rua"><b>Rua</b></label>
                    <input placeholder="Digite o nome da rua que o aluno mora" type="text" id="rua" value="<?php echo $dadosaluno['Rua_aluno']; ?>" name="rua" required>
                    <i class='bx bx-map'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="bairro"><b>Bairro</b></label>
                    <input placeholder="Digite o nome do bairro que o aluno mora" type="text" id="bairro" value="<?php echo $dadosaluno['Bairro_aluno']; ?>" name="bairro" required>
                    <i class='bx bx-map'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="cidade"><b>Cidade</b></label>
                    <input placeholder="Digite o nome da cidade que o aluno mora" type="text" id="cidade" value="<?php echo $dadosaluno['Cidade_aluno']; ?>" name="cidade" required>
                    <i class='bx bx-map'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="cpf"><b>CPF</b></label>
                    <input name="cpf" value="<?php echo $dadosaluno['Cpf_aluno']; ?>" type="text" id="cpf" inputmode="numeric"
                        maxlength="14"
                        pattern="\d{3}\.\d{3}\.\d{3}-\d{2}" required>
                    <i class='bx bx-id-card'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="rg"><b>RG</b></label>
                    <input name="rg" value="<?php echo $dadosaluno['RG_aluno']; ?>" type="text" id="rg" inputmode="numeric"
                        maxlength="14">

                    <i class='bx bxs-id-card'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="nomer"><b>Nome do Responsável </b></label>
                    <input name="responsaveln" value="<?php echo $dadosaluno['Nome_responsavel']; ?>" type="text" id="nomer">
                    <i class='bx bx-user-circle'></i>
                </div>

                <div class="input-box">
                    <label class="labels" for="telr"><b>Telefone do Responsável</b></label>
                    <input name="responsavelt" value="<?php echo $dadosaluno['Telefone_responsavel']; ?>" type="tel" id="telr">
                    <i class='bx bx-phone'></i>
                </div>
            </div>


            <button type="submit" class="register wrapper">Salvar
                <i class='bx bx-save'></i>
            </button>


        </form>
    </main>
    <script src="https://code.jquery.com/jquery-4.0.0.min.js" integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao=" crossorigin="anonymous"></script>
    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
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