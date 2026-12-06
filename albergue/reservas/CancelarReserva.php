<?php
require_once "../conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET["id"])) {
    $id = intval($_GET["id"]);
    $perfil = $_SESSION["perfil"] ?? "CLIENTE";

    $stmt = $pdo->prepare("SELECT * FROM reserva WHERE id = ?");
    $stmt->execute([$id]);
    $r = $stmt->fetch();

    if (!$r) {
        echo "Reserva não encontrada.";
        exit;
    }

    // Cliente só cancela até 3 dias antes; Admin pode cancelar a qualquer momento
    if ($perfil != "ADMIN" && time() > strtotime($r["data_inicio"] . " -3 days")) {
        echo "Erro: Prazo de 3 dias antes do check-in encerrado.";
        exit;
    }

    $novoStatusPag = ($r["status_pagamento"] == "PAGO") ? "ESTORNADO" : "PENDENTE";
    $statusTabPag  = ($r["status_pagamento"] == "PAGO") ? "ESTORNADO" : "CANCELADO";

    $pdo->prepare("UPDATE reserva SET status_reserva = 'CANCELADA', status_pagamento = ? WHERE id = ?")
        ->execute([$novoStatusPag, $id]);

    $pdo->prepare("UPDATE pagamento SET status = ? WHERE id_reserva = ?")
        ->execute([$statusTabPag, $id]);

    echo "Cancelamento bem sucedido!";
}