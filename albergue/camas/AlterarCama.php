<?php
require_once "../conexao.php";

if (($_SESSION["perfil"] ?? "") != "ADMIN") {
    die("Acesso restrito ao administrador.");
}

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET["id"])) {
    header("Content-Type: application/json; charset=utf-8");
    $id = trim($_GET["id"]);
    $stmt = $pdo->prepare("SELECT * FROM cama WHERE id = ?");
    $stmt->execute([$id]);
    $dados = $stmt->fetch();

    if ($dados) {
        echo json_encode([
            "encontrado" => true,
            "tipo" => $dados["tipo"],
            "posicao" => $dados["posicao"],
            "valor" => $dados["valor"],
            "status" => $dados["status"],
            "observacoes" => $dados["observacoes"] ?? ""
        ]);
    } else {
        echo json_encode(["encontrado" => false]);
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id     = trim($_POST["id"] ?? "");
    $tipo   = $_POST["tipo"] ?? "SOLTEIRO";
    $pos    = $_POST["posicao"] ?? "CENTRO";
    $valor  = floatval($_POST["valor"] ?? 0);
    $status = $_POST["status"] ?? "ATIVA";
    $obs    = trim($_POST["observacoes"] ?? "");

    try {
        $stmt = $pdo->prepare("UPDATE cama SET tipo = ?, posicao = ?, valor = ?, status = ?, observacoes = ? WHERE id = ?");
        $stmt->execute([$tipo, $pos, $valor, $status, $obs, $id]);
        echo "Alteração bem sucedida";
    } catch (PDOException $e) {
        echo "Erro ao alterar cama: " . $e->getMessage();
    }
}