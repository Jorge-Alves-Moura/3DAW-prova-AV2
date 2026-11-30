<?php
require_once "../conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_quarto = int($_POST["id_quarto"] ?? "");
    $id_cama = int($_POST["id_cama"] ?? "");
    $status_cama = bool($_POST["status_cama"] ?? "");
    $valor_cama = float($_POST["valor_cama"] ?? "");
    $tipo = bool($_POST["tipo"] ?? "");
    $altura = bool($_POST["altura"] ?? "");
    $posicao = trim($_POST["posicao"] ?? "");

    try {
        $stmt = $pdo->prepare(
            "INSERT INTO cama (id_quarto, id_cama, tipo, altura, posicao, valor_cama, status_cama) 
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $id_quarto,
            $id_cama,
            $tipo,
            $altura,
            $posicao,
            $valor_cama,
            $status_cama
        ]);

        echo "Inclusão bem sucedida!";
    }
}