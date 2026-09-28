<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}

include('../../php/conexao.php');
$idProfessor = $_SESSION['id_professor'];

// Busca os alunos ativos que possuem aulas ativas
// vinculadas ao professor informado

$sql = "SELECT DISTINCT Aluno.ID_aluno, Aluno.Nome_aluno
        FROM Aluno
        INNER JOIN Aula
            ON Aula.COD_aluno = Aluno.ID_aluno
        LEFT JOIN Pagamento 
            ON Pagamento.COD_aula = Aula.ID_aula
        WHERE Aluno.Status_aluno = 'ATIVO'
        AND Aula.Status_aula = 'ATIVO'
        AND Pagamento.COD_aula IS NULL
        ORDER BY Aluno.Nome_aluno";

$stmt = $conexao->prepare($sql);
$stmt->execute();

$resultadoAlunos = $stmt->get_result();

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Pagamento</title>
    <link rel="stylesheet" href="../../styles/Tok.css">
    <link rel="stylesheet" href="../../styles/pagamento.css">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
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
            <li><a href="Editar_adm.php" class="welcome">Olá, Admin-<?php echo nomeExibido($_SESSION['usuario']); ?></a></li>
        </ul>
    </nav>


    <main class="payment-page">

        <div class="payment">
            <i class='bx bxs-receipt'></i>
            <h1>Registro de Pagamento</h1>
            <p>Preencha os dados abaixo para confirmar o pagamento do aluno</p>
        </div>


        <?php

        if (isset($_SESSION['mensagem'])) {
            echo $_SESSION['mensagem'];
            unset($_SESSION['mensagem']);
        }
        ?>
        <form method="POST" action="../../php/cadastrar_pagamento.php" class="payment-form" id="formPagamento">
            <div class="form-left">

                <div class="input-box aluno-pesquisa">

                    <label class="labels" for="aluno">
                        <h3><i class='bx bx-user'></i>Aluno<span class="obrigatorio"> *</span></h3>
                    </label>

                    <select name="aluno" id="aluno" required>

                        <option value="">Selecione o aluno</option>

                        <?php while ($aluno = $resultadoAlunos->fetch_assoc()) { ?>

                            <option value="<?php echo $aluno['ID_aluno']; ?>">
                                <?php echo htmlspecialchars($aluno['Nome_aluno']); ?>
                            </option>

                        <?php } ?>

                    </select>

                </div>
                <h3>
                    <i class='bx bx-music'></i>
                    Aula<span class="obrigatorio"> *</span>
                </h3>


                <div class="input-box">

                    <select name="aula" id="aula" required>

                        <option value="">
                            Selecione a aula<span class="obrigatorio"> *</span>
                        </option>


                    </select>

                </div>
            </div>

            <div class="form-right">
                <h3><i class='bx bx-money'></i> Valor<span class="obrigatorio"> *</span></h3>
                <div class="input-box">
                    <input placeholder="R$ 0,00" type="text" name="valor" id="valor" inputmode="decimal" required>
                    <i class='bx bx-money'></i>
                </div>



                <h3><i class='bx bx-calendar'></i> Referência<span class="obrigatorio"> *</span></h3>
                <div class="input-box">
                    <input type="month" id="referencia" name="referencia" min="2026-01" required>
                    <i class='bx bx-calendar'></i>
                </div>



                <h3><i class='bx bx-calendar-check'></i> Data do Pagamento<span class="obrigatorio"> *</span></h3>
                <div class="input-box">
                    <input type="date" id="dataPagamento" name="dataPagamento">
                    <i class='bx bx-calendar-check'></i>
                </div>
              

            </div>

            <div class="payment-actions">
                <button type="submit" class="register">
                    <i class='bx bx-check-circle'></i>
                    Confirmar Pagamento
                </button>
      <a
                    href="Lista_pagamento.php" class="back"> <i class='bx bx-list-ul'></i> Lista de pagamentos

                </a>

            </div>

        </form>

    </main>
    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/ocult.js"></script>
    <script src="../../js/maskFormatter.js"></script>
    <script src="../../js/current_time.js"></script>



    
    <!-- Script feito com auxílio de IA (Gpt)-->
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

    <script>
        //TomSelect é a biblioteca importada para fazer os selects virarem pesquisa
        new TomSelect("#aluno", {
    placeholder: "Selecione o aluno...",
    searchField: ["text"],
    create: false,
    allowEmptyOption: false,
    hidePlaceholder: true
});
    </script>

    <script>
    const aluno = document.getElementById("aluno");
    const aula = document.getElementById("aula");
    const inputValor = document.getElementById("valor");

    // Evento quando o aluno é alterado
    aluno.addEventListener("change", function() {
        let idAluno = this.value;

        aula.innerHTML = '<option value="">Carregando aulas...</option>';
        inputValor.value = ''; // Limpa o valor da aula anterior

        if (!idAluno) {
            aula.innerHTML = '<option value="">Selecione a aula</option>';
            return;
        }

        fetch("../../php/buscar_aulas.php?id=" + idAluno)
            .then(resposta => resposta.text())
            .then(dados => {
                aula.innerHTML = '<option value="">Selecione a aula</option>' + dados;
            });
    });

    // Evento quando a aula é alterada
    aula.addEventListener("change", function () {
        const optionSelected = this.options[this.selectedIndex];
        const valorRaw = optionSelected.getAttribute('data-valor');

        if (valorRaw) {
            // Substitui vírgula por ponto para converter corretamente no JS
            const valorTratado = valorRaw.replace('.', '').replace(',', '.');
            const valorNumerico = parseFloat(valorTratado);

            if (!isNaN(valorNumerico)) {
                inputValor.value = valorNumerico.toLocaleString('pt-BR', {
                    style: 'currency',
                    currency: 'BRL'
                });
            } else {
                inputValor.value = 'R$ ' + valorRaw;
            }
        } else {
            inputValor.value = '';
        }
    });
</script>

</body>

</html>