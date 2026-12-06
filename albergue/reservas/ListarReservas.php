<?php
require_once "../conexao.php";

$perfil = $_SESSION["perfil"] ?? "CLIENTE";
$id_usuario = $_SESSION["id_usuario"] ?? 0;

if ($perfil == "ADMIN") {
    $stmt = $pdo->query("SELECT * FROM reserva ORDER BY id DESC");
} else {
    $stmt = $pdo->prepare("SELECT * FROM reserva WHERE id_usuario = ? ORDER BY id DESC");
    $stmt->execute([$id_usuario]);
}

while ($r = $stmt->fetch()) {
    $id = $r["id"];
    $pedido = htmlspecialchars($r["codigo_pedido"]);
    $cama = htmlspecialchars($r["id_cama"]);
    $inicio = $r["data_inicio"];
    $fim = $r["data_fim"];
    $statusRes = $r["status_reserva"];
    $statusPag = $r["status_pagamento"];

    echo "<tr>";
    echo "<td>$id</td>";
    echo "<td>$pedido</td>";
    echo "<td>$cama</td>";
    echo "<td>$inicio</td>";
    echo "<td>$fim</td>";
    echo "<td>$statusRes</td>";
    echo "<td>$statusPag</td>";
    echo "<td>";
    if ($statusRes == "CONFIRMADA") {
        echo "<a href='AlterarReserva.html?id=$id'><button type='button' class='sec'>Alterar</button></a> ";
        echo "<button type='button' class='perigo' onclick=\"CancelarReserva($id)\">Cancelar</button>";
    } else {
        echo "Cancelada";
    }
    echo "</td>";
    echo "</tr>";
}