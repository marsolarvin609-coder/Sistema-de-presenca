<?php
function auditar(
    $mysqli,
    $acao,
    $tabela,
    $registro_id = null,
    $antes = null,
    $depois = null
) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $usuario_id   = $_SESSION['id'];
    $usuario_tipo = $_SESSION['tipo'];
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'N/A';

    $stmt = $mysqli->prepare("
        INSERT INTO auditoria
        (usuario_id, usuario_tipo, acao, tabela_afetada, registro_id, dados_antes, dados_depois, ip)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "isssisss",
        $usuario_id,
        $usuario_tipo,
        $acao,
        $tabela,
        $registro_id,
        $antes,
        $depois,
        $ip
    );

    $stmt->execute();
}
