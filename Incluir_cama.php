<?php
require_once "../conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_quarto = (int) ($_POST["id_quarto"] ?? 0);
    $status_cama = (bool) ($_POST["status_cama"] ?? false);
    $valor_cama = (float) ($_POST["valor_cama"] ?? 0);
    $tipo = trim($_POST["tipo"] ?? "");
    $altura = trim($_POST["altura"] ?? "");
    $posicao = trim($_POST["posicao"] ?? "");

    try {
        // Verifica o maior ID de cama dentro do quarto
        $stmt = $pdo->prepare(
            "SELECT MAX(id_cama) AS maior_id 
             FROM cama 
             WHERE id_quarto = ?"
        );

        $stmt->execute([$id_quarto]);

        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        // Se for a primeira cama, começa em 1
        $id_cama = ($resultado['maior_id'] ?? 0) + 1;

        // Realiza a inclusão
        $stmt = $pdo->prepare(
            "INSERT INTO cama 
            (id_quarto, id_cama, tipo, altura, posicao, valor_cama, status_cama) 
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
    catch (PDOException $e) {
        echo "Erro na inclusão: " . $e->getMessage();
    }
}