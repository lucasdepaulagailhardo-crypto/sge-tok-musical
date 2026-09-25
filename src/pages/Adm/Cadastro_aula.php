<?php
session_start();

$inf = $_SESSION['dados_aula'] ?? [];

unset($_SESSION['dados_aula']);

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}

include('../../php/conexao.php');
$idProfessor = $_SESSION['id_professor'];


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $aluno = $_POST['aluno'];
    $professor = $_POST['professor'];
    $curso = $_POST['curso'];
    $dia = $_POST['dia'];
    $valor = $_POST['valor'];
    $inicio = $_POST['inicio'];
    $final = $_POST['final'];

    $valor = str_replace("R$", "", $valor);
    $valor = str_replace(".", "", $valor);
    $valor = str_replace(",", ".", $valor);
    $valor = trim($valor);


    //Faz um select nos alunos ativos
    $sql = "SELECT ID_aluno
        FROM Aluno
        WHERE ID_aluno = ?
        AND Status_aluno = 'ATIVO'";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $aluno);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 0) {
        //Guarda os dados das aulas para não perder quando recarregar
        $_SESSION['dados_aula'] = $_POST;

        $_SESSION['mensagem'] =
            "<p class='error' id='erro_login'>
        Selecione um aluno válido!
    </p>";

        header("Location: Cadastro_aula.php");
        exit();
    }

    if ($final <= $inicio) {

        $_SESSION['dados_aula'] = $_POST;

        $_SESSION['mensagem'] =
            "<p class='error' id='erro_login'>O horário final deve ser maior que o horário inicial!</p>";

        header("Location: Cadastro_aula.php");
        exit();
    }


    // Converte os horários de início e fim para DateTime e calcula a duração da aula em minutos
    $inicioHora = new DateTime($inicio);
    $finalHora = new DateTime($final);

    $duracao = $inicioHora->diff($finalHora);

    $minutos = ($duracao->h * 60) + $duracao->i;


    if ($minutos != 50) {

        $_SESSION['dados_aula'] = $_POST;
        $_SESSION['mensagem'] =
            "<p class='error' id='erro_login'>A aula deve ter exatamente 50 minutos!</p>";

        header("Location: Cadastro_aula.php");
        exit();
    }


    // Verifica se já existe uma aula inativa com o mesmo aluno, professor, dia e horário
    $sql = "
SELECT ID_aula
FROM Aula
WHERE COD_aluno = ?
AND COD_professor = ?
AND Dia_semana = ?
AND Valor_aula = ?
AND Horario_inicio = ?
AND Horario_final = ?
AND Status_aula = 'INATIVO'
LIMIT 1
";


    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "iisdss",
        $aluno,
        $professor,
        $dia,
        $valor,
        $inicio,
        $final
    );

    $stmt->execute();

    $resultado = $stmt->get_result();


    if ($resultado->num_rows > 0) {


        $dados = $resultado->fetch_assoc();



    //Reativa a aula caso esteja inativa
        $sql = "
    UPDATE Aula
    SET Status_aula='ATIVO', COD_curso=?
    WHERE ID_aula=?
    ";


        $stmt = $conexao->prepare($sql);

        $stmt->bind_param(
            "ii",
            $curso,
            $dados['ID_aula']
        );


        $stmt->execute();


        $_SESSION['mensagem'] =
            "<p class='ok' id='erro_login'>
    Aula reativada com sucesso!
    </p>";


        header("Location: Cadastro_aula.php");
        exit();
    }




   // Verifica se os horários das aulas se sobrepõem para os professores
    $sql = "SELECT ID_aula
        FROM Aula
        WHERE COD_professor = ?
        AND Dia_semana = ?
        AND Horario_inicio < ?
        AND Horario_final > ?
        AND Status_aula = 'ATIVO'";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "isss",
        $professor,
        $dia,
        $final,
        $inicio
    );

    $stmt->execute();

    $resultado = $stmt->get_result();


    if ($resultado->num_rows > 0) {
        $_SESSION['dados_aula'] = $_POST;

        $_SESSION['mensagem'] =
            "<p class='error' id='erro_login'>Esse professor já possui uma aula nesse horário!</p>";

        header("Location: Cadastro_aula.php");
        exit();
    }


 // Verifica se os horários das aulas se sobrepõem para os alunos
    $sql = "SELECT ID_aula
        FROM Aula
        WHERE COD_aluno = ?
        AND Dia_semana = ?
        AND Horario_inicio < ?
        AND Horario_final > ?
        AND Status_aula = 'ATIVO'";


    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "isss",
        $aluno,
        $dia,
        $final,
        $inicio
    );

    $stmt->execute();

    $resultado = $stmt->get_result();


    if ($resultado->num_rows > 0) {
        $_SESSION['dados_aula'] = $_POST;
        $_SESSION['mensagem'] =
            "<p class='error'>Esse aluno já possui uma aula nesse horário!</p>";

        header("Location: Cadastro_aula.php");
        exit();
    }





    //Cadastra a aula

    $sql = "INSERT INTO Aula
    (COD_aluno, COD_professor, COD_curso, Dia_semana, Valor_aula, Horario_inicio, Horario_final, Status_aula)

    VALUES (?,?,?,?,?,?,?,?)";


    $stmt = $conexao->prepare($sql);

    $status = "ATIVO";
    $stmt->bind_param(
        "iiisdsss",
        $aluno,
        $professor,
        $curso,
        $dia,
        $valor,
        $inicio,
        $final,
        $status
    );


    if ($stmt->execute()) {

        $_SESSION['mensagem'] =
            "<p class='ok' id='erro_login'>Aula cadastrada com sucesso!</p>";
    } else {
        $_SESSION['dados_aula'] = $_POST;

        $_SESSION['mensagem'] =
            "<p class='error' id='erro_login'>Erro ao cadastrar aula!</p>";
    }


    header("Location: Cadastro_aula.php");
    exit();
}


?>



<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aula</title>
    <link
        href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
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
            <li><a href="Cadastro_aula.php">Cadastrar Aula</a></li>
            <li><a href="Pagamento.php"> Pagamento</a></li>
            <li><a href="../../php/logout.php" onclick="return confirmarSaida();">Sair</a></li>
            <li><a href="Editar_adm.php" class="welcome">Olá, Admin-<?php echo nomeExibido($_SESSION['usuario']); ?></a></li>
        </ul>
    </nav>






    <main class="container">
        <i class='bx bx-calendar-event wrapper'></i>
        <form method="POST">
            <h1>Cadastro de Aula</h1>
            <h5>Preencha os dados das aulas</h5>

            <!--Mostra as mensagens de sucesso ou erro-->
            <?php
            if (isset($_SESSION['mensagem'])) {
                echo $_SESSION['mensagem'];
                unset($_SESSION['mensagem']);
            }
            ?>


            <div class="form-grid">

                <div class="input-box aluno-pesquisa">


                    <div class="input-box">

                        <label class="labels" for="aluno">
                            <b>Aluno</b>

                        </label>

                        <select name="aluno" id="aluno" required>

                            <option value="">Selecione o aluno</option>

                            <?php

        //Mostra todos os alunos ativos em ordem alfabetica
            $sql = "
            SELECT ID_aluno, Nome_aluno
            FROM Aluno
            WHERE Status_aluno = 'ATIVO'
            ORDER BY Nome_aluno
        ";

                            $resultado = $conexao->query($sql);

    // Percorre os alunos encontrados no banco e cria uma opção no select para cada aluno,
    //usando o ID como valor e o nome como texto.   

                            while ($aluno = $resultado->fetch_assoc()) {

                             // Verifica se esse aluno foi selecionado antes do erro
    $selecionado = ($inf['aluno'] ?? '') == $aluno['ID_aluno']
        ? 'selected'
        : '';

                                echo "
                <option value='{$aluno['ID_aluno']}' $selecionado>
                    " . htmlspecialchars($aluno['Nome_aluno']) . "
                </option>
            ";
                            }

                            ?>

                        </select>

                        <i class='bx bx-user'></i>



                    </div>
                </div>


                <div class="input-box1">
                    <label class="labels" for="professor"><b>Professor responsável</b></label>

                    <select name="professor" id="professor" required>



                        <?php
                        $sql = "SELECT ID_professor, Nome_professor FROM Professor WHERE Status_professor='ATIVO' ";
                        $resultado = $conexao->query($sql);

                        while ($professor = $resultado->fetch_assoc()) {


    // Verifica se esse professor foi selecionado antes do erro
    $selecionado = ($inf['professor'] ?? '') == $professor['ID_professor']
        ? 'selected'
        : '';
                            echo "<option value='{$professor['ID_professor']}' $selecionado>
                        {$professor['Nome_professor']}
                                  </option>";
                        }
                        ?>

                    </select>

                    <i class='bx bx-user-voice'></i>
                </div>


                <div class="input-box">
                    <label class="labels" for="curso"><b>Instrumento</b></label>

                    <select name="curso" id="curso" required>
                        <option value="">Selecione o curso</option>


                        <?php
                        $sql = "SELECT ID_curso, Nome_curso, Valor_curso FROM Curso WHERE Status_curso='ATIVO'";
                        $resultado = $conexao->query($sql);
            // Percorre os cursos encontrados no banco e deixa selecionado o curso que foi escolhido anteriormente, se houver.
                        while ($curso = $resultado->fetch_assoc()) {

                            $selecionado = ($inf['curso'] ?? '') == $curso['ID_curso']
                                ? 'selected'
                                : '';

                            echo "<option value='{$curso['ID_curso']}' data-valor='{$curso['Valor_curso']}' $selecionado>
    {$curso['Nome_curso']}
    </option>";
                        }
                        ?>
                    </select>

                    <i class='bx bx-music'></i>
                </div>


                <div class="input-box">

<!-- Percorre todos os dias da semana e deixa selecionado caso a pagina recarregue -->

                    <label class="labels" for="dia"><b>Dia da semana</b></label>

                    <select name="dia" id="dia" required>
            
                        <option value="">Selecione o dia</option>

                        <option value="Segunda-feira"
                            <?= ($inf['dia'] ?? '') == 'Segunda-feira' ? 'selected' : '' ?>>
                            Segunda-feira
                        </option>

                        <option value="Terça-feira"
                            <?= ($inf['dia'] ?? '') == 'Terça-feira' ? 'selected' : '' ?>>
                            Terça-feira
                        </option>

                        <option value="Quarta-feira"
                            <?= ($inf['dia'] ?? '') == 'Quarta-feira' ? 'selected' : '' ?>>
                            Quarta-feira
                        </option>

                        <option value="Quinta-feira"
                            <?= ($inf['dia'] ?? '') == 'Quinta-feira' ? 'selected' : '' ?>>
                            Quinta-feira
                        </option>

                        <option value="Sexta-feira"
                            <?= ($inf['dia'] ?? '') == 'Sexta-feira' ? 'selected' : '' ?>>
                            Sexta-feira
                        </option>

                        <option value="Sábado"
                            <?= ($inf['dia'] ?? '') == 'Sábado' ? 'selected' : '' ?>>
                            Sábado
                        </option>

                    </select>

                    <i class='bx bx-calendar'></i>

                </div>


                <div class="input-box">

                    <label class="labels" for="inicio"><b>Horário inicial</b></label>

                    <input
                        type="time"
                        id="horarioInicio"
                        value="<?= htmlspecialchars($inf['inicio'] ?? '') ?>"
                        name="inicio"
                        required>

                    <i class='bx bx-time'></i>

                </div>


                <div class="input-box">

                    <label class="labels" for="final"><b>Horário final</b></label>

                    <input
                        type="time"
                        id="horarioFinal"
                        value="<?= htmlspecialchars($inf['final'] ?? '') ?>"
                        name="final"
                        readonly
                        >

                    <i class='bx bx-time-five'></i>

                </div>

            </div>

            <div class="input-box-centralizado">

                <div class="input-box ">
                <label class='labels' for="valor"><b>Valor</b></label>
                <input placeholder="R$ 0,00" type="text" name="valor" value="<?= htmlspecialchars($inf['valor'] ?? '') ?>" id='valor' inputmode="decimal" required>
                    <i class='bx bx-money'></i>
                </div>

            </div>

            <button type="submit" class="register wrapper">Registrar Aula
                <i class='bx bx-save'></i>
            </button>
            <a href="Lista_aulas.php" class="back ">Lista de Aulas
                <i class='bx bx-list-ul'></i>

            </a>

        </form>
    </main>

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/maskFormatter.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/ocult.js"></script>


  <!-- Importa a blibioteca tom select -->
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

<!--Script que ativa o tom select no campo de aluno -->
<!--Script desenvolvido com auxílio de inteligência artificial (ChatGPT)-->
    <script>
  new TomSelect("#aluno", {
    placeholder: "Selecione o aluno...",
    searchField: ["text"],
    create: false,
    allowEmptyOption: false,
    hidePlaceholder: true
});
    </script>

<!-- Feito com auxílio de Gemini -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
        const inputHorarioInicio = document.getElementById('horarioInicio');
        const inputHorarioFinal = document.getElementById('horarioFinal');

        inputHorarioInicio.addEventListener('change', function (){
        const valorInicio = this.value;

        if(valorInicio){
            const [horas, minutos] = valorInicio.split(':').map(Number);

            const data = new Date();
            data.setHours(horas);
            data.setMinutes(minutos + 50);

            // Corrigido: '0' entre aspas no padStart
            const horaFinal = String(data.getHours()).padStart(2, '0');
            const minutoFinal = String(data.getMinutes()).padStart(2, '0');
        
            // Corrigido: uso de crases `` para interpolação da string
            inputHorarioFinal.value = `${horaFinal}:${minutoFinal}`;
        }
    });
});
    </script>

<!-- Feito com auxílio do Gemini -->
<script>
    document.addEventListener('DOMContentLoaded', function (){
        const selectedCurso = document.getElementById('curso');
        const inputValor = document.getElementById('valor');

        function valorPadraoCurso (){
            const optionSelected = selectedCurso.options[selectedCurso.selectedIndex];
            const valorCurso = optionSelected.getAttribute('data-valor');

            if (valorCurso) {
            const valorNumerico = parseFloat(valorCurso);

            inputValor.value = valorNumerico.toLocaleString('pt-BR', {
                style: 'currency',
                currency: 'BRL'
            });
        } else {
            inputValor.value = '';
        }
    }

    selectedCurso.addEventListener('change', valorPadraoCurso);

    if (selectedCurso.value) {
        valorPadraoCurso();
    }

    });
</script>

</body>

</html>