<?php

include('conexao.php');

$pastaBackup = __DIR__ . "/backups";


if (!is_dir($pastaBackup)) {
    mkdir($pastaBackup, 0777, true);
}

$data = date("Y-m-d_H-i-s");
$arquivo = $pastaBackup . "/backup_" . $data . ".sql";


$mysqldump = "C:\\xampp\\mysql\\bin\\mysqldump.exe";


$comando = "\"$mysqldump\" -h $host -u $usuario";

if ($senha != "") {
    $comando .= " -p$senha";
}

$comando .= " $banco > \"$arquivo\"";


exec($comando, $saida, $retorno);

if ($retorno == 0) {
    echo "Backup realizado com sucesso!";
} else {
    echo "Erro ao realizar backup.";
}

?>