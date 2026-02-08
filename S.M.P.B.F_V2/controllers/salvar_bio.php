<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

$dados = json_decode(file_get_contents("php://input"), true);

if (!isset($dados['descriptor'])) {
    echo json_encode(["status" => "erro"]);
    exit;
}

$descriptor = json_encode($dados['descriptor']);
$data = date("Y-m-d");

$stmt = $mysqli->prepare(
    "INSERT INTO biometria_facial (codificacao_facial, data_captura)
     VALUES (?, ?)"
);

$stmt->bind_param("ss", $descriptor, $data);

if ($stmt->execute()) {

    $id = $stmt->insert_id;

    // GUARDA NA SESSION
    $_SESSION['id_biometria_capturada'] = $id;

    echo json_encode([
        "status" => "sucesso",
        "id_biometria" => $id
    ]);

} else {
    echo json_encode(["status" => "erro"]);
}
