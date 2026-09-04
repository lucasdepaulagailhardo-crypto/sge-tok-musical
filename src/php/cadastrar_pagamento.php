<?php

session_start();

include("conexao.php");


if ($_SERVER['REQUEST_METHOD'] == "POST") {


    $aula = htmlspecialchars($_POST['aula']);
    $valor = htmlspecialchars($_POST['valor']);
    $referencia = htmlspecialchars($_POST['referencia']);
    $dataPagamento = !empty($_POST['dataPagamento'])
        ? $_POST['dataPagamento']
        : NULL;


    // Define janeiro de 2026 como a menor referência permitida
    $minReferencia = '2026-01';


    // Não permite referência anterior a janeiro de 2026
    if ($referencia < $minReferencia) {

        $_SESSION['mensagem'] =
            "<p class='error' id='erro_login'>
            A referência não pode ser anterior a janeiro de 2026.
        </p>";

        if ($_SESSION['tipo'] == 'ADM') {
            header("Location: ../pages/Adm/Pagamento.php");
        } else {
            header("Location: ../pages/Prof/Pagamento.php");
        }

        exit();
    }



    if (empty($dataPagamento)) {

        $_SESSION['mensagem'] =
            "<p class='error' id='erro_login'>
            Informe a data do pagamento.
        </p>";

        if ($_SESSION['tipo'] == 'ADM') {
            header("Location: ../pages/Adm/Pagamento.php");
        } else {
            header("Location: ../pages/Prof/Pagamento.php");
        }

        exit();
    }


// Obtém o mês e o ano da data de pagamento para definir o período de referência
    $mesPagamento = date(
        'Y-m',
        strtotime($dataPagamento)
    );


 // Impede que a referência seja posterior ao mês em que o pagamento foi realizado
    if ($referencia > $mesPagamento) {

        $_SESSION['mensagem'] =
            "<p class='error' id='erro_login'>
            A referência não pode ser posterior ao mês do pagamento.
        </p>";

        if ($_SESSION['tipo'] == 'ADM') {
            header("Location: ../pages/Adm/Pagamento.php");
        } else {
            header("Location: ../pages/Prof/Pagamento.php");
        }

        exit();
    }

    // Converte a referência para o formato de data utilizado no banco de dados
    $mesReferencia = $referencia . "-01";



  // Converte o valor recebido do formato monetário brasileiro para o formato numérico
    $valor = str_replace("R$", "", $valor);
    $valor = str_replace(".", "", $valor);
    $valor = str_replace(",", ".", $valor);






    $sql = "
SELECT Aluno.Data_matricula
FROM Aula
INNER JOIN Aluno
ON Aula.COD_aluno = Aluno.ID_aluno
WHERE Aula.ID_aula = ?
AND Aula.Status_aula = 'ATIVO'
";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $aula);
    $stmt->execute();

    $dadosAluno = $stmt->get_result()->fetch_assoc();


 // Obtém apenas o dia da matrícula para calcular a data de vencimento
    $diaMatricula = date(
        "d",
        strtotime($dadosAluno['Data_matricula'])
    );



    $vencimento = $referencia . "-" . $diaMatricula;








    $status = "PAGO";







    $sql = "
    SELECT ID_pagamento
    FROM Pagamento
    WHERE COD_aula = ?
    AND Mes_referencia = ?
    ";


    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "is",
        $aula,
        $mesReferencia
    );


    $stmt->execute();


    $resultado = $stmt->get_result();



    if ($resultado->num_rows > 0) {

        $_SESSION['mensagem'] =
            "<p class='error' id='erro_login'>Esse pagamento já foi registrado!</p>";

        if ($_SESSION['tipo'] == 'ADM') {
            header("Location: ../pages/Adm/Pagamento.php");
        } else {
            header("Location: ../pages/Prof/Pagamento.php");
        }
        exit();
    }






    $sql = "
    INSERT INTO Pagamento
    (
       
        Valor,
        Mes_referencia,
        Data_vencimento,
        Data_pagamento,
        Status_pagamento,
        COD_aula
    )

    VALUES
    (?,?,?,?,?,?)";



    $stmt = $conexao->prepare($sql);


    $stmt->bind_param(
        "dssssi",
        $valor,
        $mesReferencia,
        $vencimento,
        $dataPagamento,
        $status,
        $aula
    );



    if ($stmt->execute()) {


        $_SESSION['mensagem'] =
            "<p class='ok' id='erro_login'>Pagamento registrado com sucesso!</p>";
    } else {


        $_SESSION['mensagem'] =
            "<p class='error' id='erro_login'>Erro ao registrar pagamento.</p>";
    }



    if ($_SESSION['tipo'] == 'ADM') {
        header("Location: ../pages/Adm/Pagamento.php");
    } else {
        header("Location: ../pages/Prof/Pagamento.php");
    }
    exit();
}
