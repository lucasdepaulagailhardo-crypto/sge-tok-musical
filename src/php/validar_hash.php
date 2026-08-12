<?php
session_start();

include("conexao.php");

$usuario = $_POST["u"];
$senha = $_POST["s"];

$sql = "SELECT * FROM Professor WHERE Email_professor = ?";

$stmt = $conexao->prepare($sql);

$stmt->bind_param("s", $usuario);

$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows > 0){
    $professor = $resultado->fetch_assoc();

    if(password_verify($senha, $professor["senha"])){

    $_SESSION['usuario'] = $professor['Nome_professor'];
    $_SESSION['telefone'] = $professor['Telefone_professor'];
    $_SESSION['email'] = $professor['Email_professor'];
    $_SESSION['senha'] = $professor['Senha_professor'];
    $_SESSION['id_professor'] = $professor['ID_professor'];
    $_SESSION['tipo'] = $professor['Tipo_professor'];
    

    echo "ok";

}else{

    echo "erro";
}
}else{
    echo "erro";


}

?>