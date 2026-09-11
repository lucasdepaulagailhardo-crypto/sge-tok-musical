<?php

//Código feito com auxílio as aulas de programçao web na Etec

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "tokmusical";

$conexao = new mysqli($host, $usuario, $senha, $banco, 3306);

if ($conexao->connect_error) {

    die("Erro na conexão: " . $conexao->connect_error);
}

function nomeExibido($nomeCompleto)
{

    $partes = explode(" ", trim($nomeCompleto));

    if (count($partes) > 1) {
        return $partes[0] . " " . end($partes);
    }

    return $partes[0];
}
