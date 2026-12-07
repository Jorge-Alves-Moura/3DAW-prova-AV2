<?php
require_once "../conexao.php";

$perfil = $_SESSION["perfil"] ?? "";

if ($perfil !== "ADMIN") {
    die("<tr><td colspan='6'>Acesso negado. Área restrita a administradores.</td></tr>");
}

$sql = "SELECT r.*, u.nome AS nome_hospede, u.telefone, p.forma_pagamento, p.valor_total
        FROM reserva r
        JOIN usuario u ON r.id_usuario = u.id
        LEFT JOIN pagamento p ON p.id_reserva = r.id
        ORDER BY r.id DESC";
$stmt = $pdo->query($sql);

while ($r = $stmt->fetch()) {
    $id = $r["id"];
    $pedido = htmlspecialchars($r["codigo_pedido"]);
    $hospede = htmlspecialchars($r["nome_hospede"]);
    $tel = htmlspecialchars($r["telefone"] ?? "");
    $cama = htmlspecialchars($r["id_cama"]);
    $inicio = $r["data_inicio"];
    $fim = $r["data_fim"];
    $forma = $r["forma_pagamento"] ?? "-";
    $valor = isset($r["valor_total"]) ? "R$ " . number_format($r["valor_total"], 2, ",", ".") : "-";
    $statusRes = $r["status_reserva"];
    $statusPag = $r["status_pagamento"];

    echo "<tr>";
    echo "<td><strong>$pedido</strong><br><small>$hospede ($tel)</small></td>";
    echo "<td>$cama</td>";
    echo "<td>$inicio<br>até $fim</td>";
    echo "<td>$forma<br><strong>$valor</strong></td>";
    echo "<td><span class='etiqueta'>$statusRes</span><br><span class='etiqueta'>$statusPag</span></td>";
    echo "<td>";
    // Admin pode alterar a qualquer momento (inclusive reativar se quiser)
    echo "<a href='AlterarReserva.html?id=$id'><button type='button' class='sec'>Alterar</button></a> ";
    
    if ($statusRes != "CANCELADA") {
        echo "<button type='button' class='perigo' onclick=\"CancelarReserva($id)\">Cancelar</button>";
    } else {
        echo "<span class='msg-erro'>Cancelada</span>";
    }
    echo "</td>";
    echo "</tr>";
}
