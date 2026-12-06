<?php
require_once "../conexao.php";

if (($_SESSION["perfil"] ?? "") != "ADMIN") {
    die("Acesso restrito ao administrador.");
}

if ($_SERVER['REQUEST_METHOD'] == 'GET' && ($_GET["acao"] ?? "") == "quartos") {
    $stmt = $pdo->query("SELECT nome, capacidade FROM quarto ORDER BY nome");
    while ($q = $stmt->fetch()) {
        $nome = htmlspecialchars($q["nome"]);
        echo "<option value='$nome'>$nome ({$q['capacidade']} vagas)</option>";
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $quarto = trim($_POST["nome_quarto"] ?? "");
    $numero = intval($_POST["numero"] ?? 0);
    $tipo   = $_POST["tipo"] ?? "SOLTEIRO";
    $pos    = $_POST["posicao"] ?? "CENTRO";
    $valor  = floatval($_POST["valor"] ?? 0);
    $status = $_POST["status"] ?? "ATIVA";
    $obs    = trim($_POST["observacoes"] ?? "");

    $st = $pdo->prepare("SELECT capacidade FROM quarto WHERE nome = ?");
    $st->execute([$quarto]);
    $cap = $st->fetchColumn();

    if (!$cap || $numero < 1 || $numero > $cap) {
        echo "Erro: Número da cama deve ser entre 1 e $cap!";
        exit;
    }

    $id = $quarto . "-" . str_pad($numero, 2, "0", STR_PAD_LEFT);

    try {
        $stmt = $pdo->prepare("INSERT INTO cama (id, nome_quarto, tipo, posicao, valor, status, observacoes) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $quarto, $tipo, $pos, $valor, $status, $obs]);
        echo "Inclusão bem sucedida! ID: $id";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            echo "Erro: Já existe a cama $id!";
        } else {
            echo "Erro ao incluir cama: " . $e->getMessage();
        }
    }
}