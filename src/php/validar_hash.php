<?php
session_start();

include("conexao.php");

$email = trim($_POST['email']);
$senha = $_POST["s"];

$sql = "SELECT * FROM Professor WHERE Email_professor = ?";

$stmt = $conexao->prepare($sql);

$stmt->bind_param("s", $usuario);

$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $dados = $resultado->fetch_assoc();

    if (password_verify($senha, $dados["senha"])) {

        $_SESSION['usuario'] = $dados['Nome_professor'];
        $_SESSION['telefone'] = $dados['Telefone_professor'];
        $_SESSION['email'] = $dados['Email_professor'];
        $_SESSION['senha'] = $dados['Senha_professor'];
        $_SESSION['id_professor'] = $dados['ID_professor'];
        $_SESSION['tipo'] = $dados['Tipo_professor'];


        echo "ok";
    } else {

        echo "erro";
    }
} else {
    echo "erro";
}
