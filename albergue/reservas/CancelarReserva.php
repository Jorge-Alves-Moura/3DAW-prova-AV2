<?php
require_once "../conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET["id"])) {
    $id = intval($_GET["id"]);
    $perfil = $_SESSION["perfil"] ?? "";
    $idUsuario = $_SESSION["id_usuario"] ?? 0;

    if ($idUsuario <= 0) {
        echo "Faça login para cancelar a reserva.";
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM reserva WHERE id = ?");
    $stmt->execute([$id]);
    $r = $stmt->fetch();

    if (!$r || ($perfil != "ADMIN" && $r["id_usuario"] != $idUsuario)) {
        echo "Reserva não encontrada.";
        exit;
    }

    if ($r["status_reserva"] != "CONFIRMADA") {
        echo "Erro: Reserva já cancelada.";
        exit;
    }

    // Regra do minimundo: cancelamento somente até 3 dias antes do início do período
    if (time() > strtotime($r["data_inicio"] . " -3 days")) {
        echo "Erro: Cancelamento permitido apenas até 3 dias antes do início do período.";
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
