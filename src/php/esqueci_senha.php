<?php

require_once "conexao.php"; // aqui já vem $conexao (mysqli) pronto

const TOKEN_EXPIRATION_MINUTES = 30;

/**
 * Em produção, troque por PHPMailer, Symfony Mailer, SendGrid, SES, etc.
 */
function sendEmail(string $to, string $subject, string $message): void
{
    mail($to, $subject, $message);
}

// ------------------------------------------------------------------
// Endpoint: solicitar redefinição
// ------------------------------------------------------------------
if ($_SERVER['REQUEST_URI'] === '/forgot-password' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $data  = json_decode(file_get_contents("php://input"), true);
    $email = trim($data['email'] ?? '');

    // Resposta genérica sempre igual, exista ou não o e-mail,
    // para não permitir enumeração de usuários.
    $genericResponse = ["message" => "Se o e-mail existir, um token foi enviado."];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode($genericResponse);
        exit;
    }

    $stmt = $conexao->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($user) {
        // Token real, enviado por e-mail
        $token = bin2hex(random_bytes(32));

        // Só guardamos o HASH do token no banco.
        // Assim, mesmo que o banco vaze, ninguém consegue usar os tokens.
        $tokenHash = hash('sha256', $token);

        $expiresAt = (new DateTime())
            ->modify('+' . TOKEN_EXPIRATION_MINUTES . ' minutes')
            ->format('Y-m-d H:i:s');

        // Invalida tokens antigos não usados desse e-mail
        $stmt = $conexao->prepare("UPDATE password_resets SET used = 1 WHERE email = ? AND used = 0");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->close();

        $stmt = $conexao->prepare(
            "INSERT INTO password_resets (email, token_hash, expires_at) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $email, $tokenHash, $expiresAt);
        $stmt->execute();
        $stmt->close();

        sendEmail($email, "Redefinição de senha", "Seu token: $token");
    }

    echo json_encode($genericResponse);
    exit;
}

// ------------------------------------------------------------------
// Endpoint: redefinir senha
// ------------------------------------------------------------------
if ($_SERVER['REQUEST_URI'] === '/reset-password' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $data        = json_decode(file_get_contents("php://input"), true);
    $email       = trim($data['email'] ?? '');
    $token       = $data['token'] ?? '';
    $newPassword = $data['new_password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $token === '' || $newPassword === '') {
        http_response_code(400);
        echo json_encode(["error" => "Dados inválidos"]);
        exit;
    }

    if (strlen($newPassword) < 8) {
        http_response_code(400);
        echo json_encode(["error" => "A senha deve ter no mínimo 8 caracteres"]);
        exit;
    }

    $tokenHash = hash('sha256', $token);

    $stmt = $conexao->prepare(
        "SELECT id, expires_at FROM password_resets
         WHERE email = ? AND token_hash = ? AND used = 0
         ORDER BY id DESC LIMIT 1"
    );
    $stmt->bind_param("ss", $email, $tokenHash);
    $stmt->execute();
    $reset = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$reset) {
        http_response_code(400);
        echo json_encode(["error" => "Token inválido"]);
        exit;
    }

    if (new DateTime() > new DateTime($reset['expires_at'])) {
        http_response_code(400);
        echo json_encode(["error" => "Token expirado"]);
        exit;
    }

    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // Transação para garantir consistência entre as duas atualizações
    $conexao->begin_transaction();
    try {
        $stmt = $conexao->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $hashedPassword, $email);
        $stmt->execute();
        $stmt->close();

        $stmt = $conexao->prepare("UPDATE password_resets SET used = 1 WHERE id = ?");
        $stmt->bind_param("i", $reset['id']);
        $stmt->execute();
        $stmt->close();

        $conexao->commit();
    } catch (Exception $e) {
        $conexao->rollback();
        http_response_code(500);
        echo json_encode(["error" => "Erro ao redefinir senha"]);
        exit;
    }

    echo json_encode(["message" => "Senha redefinida com sucesso!"]);
    exit;
}

http_response_code(404);
echo json_encode(["error" => "Endpoint não encontrado"]);