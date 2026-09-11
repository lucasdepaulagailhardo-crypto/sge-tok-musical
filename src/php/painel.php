<?php

//Código feito com auxílio as aulas de programçao web na Etec

session_start();
include("conexao.php");

if (empty($_POST['email']) || empty($_POST['senha'])) {

    $_SESSION['empty'] = true;
    header("Location: ../pages/Adm/Login.php");
    exit();
}

$email = htmlspecialchars($_POST['email']);
$senha = htmlspecialchars($_POST['senha']);

$sql = "SELECT * FROM Professor WHERE Email_professor = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$retorno = $stmt->get_result();

if ($retorno->num_rows > 0) {

    $professor = $retorno->fetch_assoc();

    $_SESSION['senha'] = $professor['Senha_professor'];
    $senhaCorreta = password_verify($senha, $_SESSION['senha']);


    if ($professor['Status_professor'] == 'INATIVO') {

        $_SESSION['nao_autenticado'] = true;


        header("Location: ../pages/Adm/Login.php");
        exit();
    }

    if ($senhaCorreta == $professor['Senha_professor']) {

        $_SESSION['usuario'] = $professor['Nome_professor'];
        $_SESSION['telefone'] = $professor['Telefone_professor'];
        $_SESSION['email'] = $professor['Email_professor'];
        $_SESSION['senha'] = $professor['Senha_professor'];
        $_SESSION['id_professor'] = $professor['ID_professor'];
        $_SESSION['tipo'] = $professor['Tipo_professor'];

        if ($professor['Tipo_professor'] == 'ADM') {
            header("Location: ../pages/Adm/Dashboard_adm.php");
        } else {
            header("Location: ../pages/Prof/Dashboard_professor.php");
        }

        exit();
    } else {
        $_SESSION['nao_autenticado'] = true;
        header("Location: ../pages/Adm/Login.php");
        exit();
    }
} else {

    $_SESSION['nao_autenticado'] = true;
    header("Location: ../pages/Adm/Login.php");
    exit();
}
