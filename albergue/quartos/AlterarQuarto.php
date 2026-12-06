<?php
require_once "../conexao.php";

if (($_SESSION["perfil"] ?? "") != "ADMIN") {
    die("Acesso restrito ao administrador.");
}

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET["nome"])) {
    header("Content-Type: application/json; charset=utf-8");
    $nome = trim($_GET["nome"]);
    $stmt = $pdo->prepare("SELECT * FROM quarto WHERE nome = ?");
    $stmt->execute([$nome]);
    $dados = $stmt->fetch();

    if ($dados) {
        echo json_encode([
            "encontrado" => true,
            "nome" => $dados["nome"],
            "capacidade" => $dados["capacidade"],
            "incidencia_sol" => $dados["incidencia_sol"],
            "descricao" => $dados["descricao"] ?? ""
        ]);
    } else {
        echo json_encode(["encontrado" => false]);
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST["nome"] ?? "");
    $cap  = intval($_POST["capacidade"] ?? 4);
    $sol  = $_POST["incidencia_sol"] ?? "MANHA";
    $desc = trim($_POST["descricao"] ?? "");
    if (!in_array($cap, [4, 8, 12])) {
        die("Capacidade inválida (4, 8 ou 12 vagas).");
    }
    $banheiro = ($cap == 8) ? 0 : 1;

    try {
        $stmt = $pdo->prepare("UPDATE quarto SET capacidade = ?, tem_banheiro = ?, incidencia_sol = ?, descricao = ? WHERE nome = ?");
        $stmt->execute([$cap, $banheiro, $sol, $desc, $nome]);
        echo "Alteração bem sucedida";
    } catch (PDOException $e) {
        echo "Erro ao alterar quarto: " . $e->getMessage();
    }
}