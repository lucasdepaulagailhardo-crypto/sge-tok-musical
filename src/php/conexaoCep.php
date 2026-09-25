<?php
//Código feito e adaptado com auxílio das aulas de programçao web na Etec

header('Content-Type: application/json; charset=utf-8');

$cep = filter_input(INPUT_POST, 'cep');

$cep = preg_replace('/\D/', '', (string) $cep);

if (strlen($cep) !== 8) {
    http_response_code(400);
    echo json_encode(['erro' => true, 'mensagem' => 'CEP inválido.']);
    exit();
}

$url = "https://viacep.com.br/ws/{$cep}/json/";

$contexto = stream_context_create(['http' => ['timeout' => 5]]);
$resposta = @file_get_contents($url, false, $contexto);

if ($resposta === false) {
    http_response_code(502);
    echo json_encode(['erro' => true, 'mensagem' => 'Falha ao consultar o serviço de CEP.']);
    exit();
}

$resultado = json_decode($resposta);

if (!$resultado || isset($resultado->erro)) {
    echo json_encode(['erro' => true, 'mensagem' => 'CEP não encontrado.']);
    exit();
}

echo json_encode([
    'erro'   => false,
    'rua'    => $resultado->logradouro,
    'bairro' => $resultado->bairro,
    'cidade' => $resultado->localidade,
]);