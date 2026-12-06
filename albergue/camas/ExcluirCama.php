<?php
require_once "../conexao.php";

if (($_SESSION["perfil"] ?? "") != "ADMIN") {
    die("Acesso restrito ao administrador.");
}

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET["id"])) {
    $id = trim($_GET["id"]);
    try {
        $stmt = $pdo->prepare("DELETE FROM cama WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            echo "Exclusão bem sucedida";
        } else {
            echo "Cama não encontrada";
        }
    } catch (PDOException $e) {
        echo "Erro ao excluir cama (pode haver reservas vinculadas): " . $e->getMessage();
    }
}