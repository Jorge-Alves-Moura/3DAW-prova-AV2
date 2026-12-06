<?php
require_once "../conexao.php";

if (($_SESSION["perfil"] ?? "") != "ADMIN") {
    die("Acesso restrito ao administrador.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome       = trim($_POST["nome"] ?? "");
    $capacidade = intval($_POST["capacidade"] ?? 0);
    $sol        = $_POST["incidencia_sol"] ?? "MANHA";
    $descricao  = trim($_POST["descricao"] ?? "");

    if ($nome == "" || !in_array($capacidade, [4, 8, 12])) {
        die("Informe o nome e uma capacidade válida (4, 8 ou 12 vagas).");
    }

    // Regra do minimundo: 4 e 12 vagas TÊM banheiro; 8 vagas NÃO tem
    $banheiro = ($capacidade == 8) ? 0 : 1;

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO quarto (nome, capacidade, tem_banheiro, incidencia_sol, descricao) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $capacidade, $banheiro, $sol, $descricao]);

        // Gera automaticamente todas as vagas (camas) do quarto
        $stmtCama = $pdo->prepare("INSERT INTO cama (id, nome_quarto, tipo, posicao, valor, status) VALUES (?, ?, ?, ?, ?, 'ATIVA')");
        for ($i = 1; $i <= $capacidade; $i++) {
            $idCama  = $nome . "-" . str_pad($i, 2, "0", STR_PAD_LEFT);
            $tipo    = ($i % 2 == 0) ? "BELICHE_SUPERIOR" : "BELICHE_INFERIOR";
            $posicao = ($i <= 2) ? "PERTO_JANELA" : (($i > $capacidade - 2) ? "PERTO_PORTA" : "CENTRO");
            $stmtCama->execute([$idCama, $nome, $tipo, $posicao, 50.00]);
        }

        $pdo->commit();
        echo "Quarto '$nome' ($capacidade vagas) cadastrado com todas as camas!";
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo "Erro ao cadastrar quarto (verifique se o nome já existe).";
    }
}
