<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}
// Busca os dados da aula pelo ID, junto com o nome do aluno, professor e curso relacionados.
include('../../php/conexao.php');
$id = $_GET['id'];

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
$stmt->bind_param("i", $id);
$stmt->execute();

$dadosaula = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aluno = htmlspecialchars($_POST['aluno']);
    $professor = htmlspecialchars($_POST['professor']);
    $curso = htmlspecialchars($_POST['curso']);
    $valor = htmlspecialchars($_POST['valor']);
    $dia = htmlspecialchars($_POST['dia']);
    $inicio = htmlspecialchars($_POST['inicio']);
    $final = htmlspecialchars($_POST['final']);



    $inicioHora = new DateTime($inicio);
    $finalHora = new DateTime($final);

    // Calcula a duração da aula em horas e minutos e depois converte tudo para minutos.
    $duracao = $inicioHora->diff($finalHora);

    $minutos = ($duracao->h * 60) + $duracao->i;

    //Se os minutos forem diferente de 50 da erro
    if ($minutos != 50) {

        $_SESSION['mensagem'] =
            "<p class='error' id='erro_login'>A aula deve ter exatamente 50 minutos!</p>";

        header("Location: Editar_aula.php?id=" . $id);
        exit();
    }
    //Verifica se os horarios não colidem (professor)
    $sql = "SELECT ID_aula
        FROM Aula
        WHERE COD_professor = ?
        AND Dia_semana = ?
        AND Horario_inicio < ?
        AND Horario_final > ?
        AND ID_aula <> ?";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "isssi",
        $professor,
        $dia,
        $final,
        $inicio,
        $id
    );

    $stmt->execute();

    $resultado = $stmt->get_result();


    if ($resultado->num_rows > 0) {

        $_SESSION['mensagem'] =
            "<p class='error' id='erro_login'>Esse professor já possui uma aula nesse horário!</p>";

        header("Location: Editar_aula.php?id=" . $id);
        exit();
    }


     //Verifica se os horarios não colidem (aluno)
    $sql = "SELECT ID_aula
        FROM Aula
        WHERE COD_aluno = ?
        AND Dia_semana = ?
        AND Horario_inicio < ?
        AND Horario_final > ?
        AND ID_aula <> ?";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "isssi",
        $aluno,
        $dia,
        $final,
        $inicio,
        $id
    );

    $stmt->execute();

    $resultado = $stmt->get_result();


    if ($resultado->num_rows > 0) {

        $_SESSION['mensagem'] =
            "<p class='error'>Esse aluno já possui uma aula nesse horário!</p>";

        header("Location: Editar_aula.php?id=.$id");
        exit();
        }
        
        
        $valor = preg_replace('/[^\d,]/', '',$valor); // Remove tudo que não for dígito ou vírgula
    $valor = str_replace(',', '.',$valor);        // Converte vírgula para ponto decimal
    $valor = floatval($valor);

    //Atualiza os dados da aula
    $sql = "UPDATE Aula
        SET COD_aluno = ?,
        COD_professor = ?,
        COD_curso = ?,
        Valor_aula = ?,
        Dia_semana = ?,
        Horario_inicio = ?,
        Horario_final = ?
        WHERE ID_aula = ?";


    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "iiidsssi",
        $aluno,
        $professor,
        $curso,
        $valor,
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

    header("Location: Lista_aulas.php?id=" . $id);
    exit();
}
?>



<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Aula</title>
    <link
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
            <li><a href="Cadastro_aula.php">Cadastrar Aula</a></li>
            <li><a href="Pagamento.php"> Pagamento</a></li>
            <li><a href="../../php/logout.php" onclick="return confirmarSaida();">Sair</a></li>
            <li><a href="Editar_adm.php" class="welcome">Olá, Admin-<?php echo nomeExibido($_SESSION['usuario']); ?></a></li>
        </ul>
    </nav>






    <main class="container">
        <i class='bx bx-edit wrapper'></i>
        <form method="POST">
            <h1>Editar Aulas</h1>
            <h5>Atualize os dados das aulas</h5>

            <?php
            if (isset($_SESSION['mensagem'])) {
                echo $_SESSION['mensagem'];
                unset($_SESSION['mensagem']);
            }
            ?>
            <div class="form-grid">
                <div class="input-box">
                    <label class="labels" for="professor"><b>Aluno</b></label>

                    <select name="aluno">

    <!-- Mostra o aluno da aula no select, usando o ID como valor e o nome como texto. -->
                        <option value="<?= $dadosaula['COD_aluno']; ?>">
                            <?= $dadosaula['Nome_aluno']; ?>
                        </option>


                    </select>
                    <i class='bx bx-user'></i>
                </div>
                <div class="input-box">
                    <label class="labels" for="professor"><b>Professor responsável</b></label>

                    <select name="professor" id="professor" required>
                        <option value="">Selecione o professor</option>

                        

                        <?php
     // Busca os professores ativos e mostra todos no select, deixando selecionado o professor atual da aula.
                        $sql = "SELECT ID_professor, Nome_professor FROM Professor WHERE Status_professor='ATIVO'";
                        $resultado = $conexao->query($sql);

                        while ($professor = $resultado->fetch_assoc()) {

                            $selected = ($professor['ID_professor'] == $dadosaula['COD_professor']) ? "selected" : "";

                            echo "<option value='{$professor['ID_professor']}'$selected>
                            {$professor['Nome_professor']}
                                 </option>";
                        }
                        ?>

                    </select>

                    <i class='bx bx-user-voice'></i>
                </div>


                <div class="input-box">
                    <label class="labels" for="date"><b>Instrumento</b></label>
                    <select name="curso" id="curso" required>
                        <option value="">Selecione o instrumento</option>

                          <?php
            // Busca os cursos ativos e mostra todos no select, deixando selecionado o curso atual da aula.            
                        $sql = "SELECT ID_curso, Nome_curso, Valor_curso FROM Curso WHERE Status_curso='ATIVO'";
                        $resultado = $conexao->query($sql);

                        while ($curso = $resultado->fetch_assoc()) {

                            $selected = ($curso['ID_curso'] == $dadosaula['COD_curso']) ? "selected" : "";

                            echo "<option value='{$curso['ID_curso']}' data-valor='{$curso['Valor_curso']}' $selected>
                           {$curso['Nome_curso']}
                                 </option>";
                        }
                        ?>
                    </select>
                    <i class='bx bx-music'></i>
                </div>
                <div class="input-box">
                    <label class="labels" for="dia"><b>Dia da semana</b></label>

                    <select name="dia" id="dia" required>

                        <?php
    // Percorre os dias da semana e deixa selecionado o dia atual da aula.
                        $dias = [
                            "Segunda-feira",
                            "Terça-feira",
                            "Quarta-feira",
                            "Quinta-feira",
                            "Sexta-feira",
                            "Sábado"
                        ];

                        foreach ($dias as $d) {

                            $selected = ($d == $dadosaula['Dia_semana']) ? "selected" : "";

                            echo "<option value='$d' $selected>$d</option>";
                        }

                        ?>

                    </select>

                    <i class='bx bx-calendar'></i>
                </div>
                <div class="input-box">
                    <label class="labels" for="inicio"><b>Horário inicial</b></label>

                    <input
                        type="time"
                        id="horarioInicio"
                        name="inicio"
                        value="<?= $dadosaula['Horario_inicio']; ?>"
                        required>

                    <i class='bx bx-time'></i>

                </div>


                <div class="input-box">

                    <label class="labels" for="final"><b>Horário final</b></label>

                    <input
                        type="time"
                        id="horarioFinal"
                        name="final"
                        value="<?= $dadosaula['Horario_final']; ?>"
                        readonly>

                    <i class='bx bx-time-five'></i>

                </div>

                <div class="input-box-centralizado">

                <div class="input-box ">
                <label class='labels' for="valor"><b>Valor</b></label>
                <input placeholder="R$ 0,00" type="text" name="valor" value=" R$ <?= number_format($dadosaula['Valor_aula'], 2, ",", "."); ?>" id='valor' inputmode="decimal" required>
                    <i class='bx bx-money'></i>
                </div>

            </div>

            </div>

            <button type="submit" class="register wrapper">Salvar
                <i class='bx bx-save'></i>
            </button>


        </form>
    </main>

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/maskFormatter.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/ocult.js"></script>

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

    });
</script>

</body>

</html>