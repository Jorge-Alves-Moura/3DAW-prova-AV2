<?php
require_once "../conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST["nome"] ?? "");
    $cap  = intval($_POST["capacidade"] ?? 4);
    $sol  = $_POST["incidencia_sol"] ?? "MANHA";
    $desc = trim($_POST["descricao"] ?? "");
    $banheiro = ($cap == 4 || $cap == 12) ? 1 : 0;

    try {
        $stmt = $pdo->prepare("INSERT INTO quarto (nome, capacidade, tem_banheiro, incidencia_sol, descricao) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $cap, $banheiro, $sol, $desc]);
        echo "Inclusão bem sucedida!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            echo "Erro: Já existe um quarto com esse nome!";
        } else {
            echo "Erro ao incluir quarto: " . $e->getMessage();
        }
    }
}