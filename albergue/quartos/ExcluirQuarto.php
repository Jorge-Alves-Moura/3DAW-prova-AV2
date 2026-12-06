<?php
require_once "../conexao.php";

if (($_SESSION["perfil"] ?? "") != "ADMIN") {
    die("Acesso restrito ao administrador.");
}

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET["nome"])) {
    $nome = trim($_GET["nome"]);
    try {
        $stmt = $pdo->prepare("DELETE FROM quarto WHERE nome = ?");
        $stmt->execute([$nome]);

        if ($stmt->rowCount() > 0) {
            echo "Exclusão bem sucedida";
        } else {
            echo "Quarto não encontrado";
        }
    } catch (PDOException $e) {
        echo "Erro ao excluir quarto: " . $e->getMessage();
    }
}