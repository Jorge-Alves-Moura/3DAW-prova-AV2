<?php
require_once "../conexao.php";

$id_usuario = $_SESSION["id_usuario"] ?? 0;

if ($id_usuario <= 0) {
    die("<tr><td colspan='6'>Faça login para ver suas reservas.</td></tr>");
}

$sql = "SELECT r.*, p.forma_pagamento, p.valor_total
        FROM reserva r
        LEFT JOIN pagamento p ON p.id_reserva = r.id
        WHERE r.id_usuario = ?
        ORDER BY r.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_usuario]);

$hoje = new DateTime(date("Y-m-d"));

while ($r = $stmt->fetch()) {
    $id = $r["id"];
    $pedido = htmlspecialchars($r["codigo_pedido"]);
    $cama = htmlspecialchars($r["id_cama"]);
    $inicio = $r["data_inicio"];
    $fim = $r["data_fim"];
    $forma = $r["forma_pagamento"] ?? "-";
    $valor = isset($r["valor_total"]) ? "R$ " . number_format($r["valor_total"], 2, ",", ".") : "-";
    $statusRes = $r["status_reserva"];
    $statusPag = $r["status_pagamento"];

    // Calcula diferença de dias entre hoje e o check-in
    $dataInicio = new DateTime($inicio);
    $diff = $hoje->diff($dataInicio);
    $diasRestantes = (int)$diff->format("%r%a"); // negativo se já passou, positivo se futuro

    echo "<tr>";
    echo "<td><strong>$pedido</strong></td>";
    echo "<td>$cama</td>";
    echo "<td>$inicio<br>até $fim</td>";
    echo "<td>$forma<br><strong>$valor</strong></td>";
    echo "<td><span class='etiqueta'>$statusRes</span><br><span class='etiqueta'>$statusPag</span></td>";
    echo "<td>";

    if ($statusRes == "CONFIRMADA") {
        // Regra: só pode alterar se faltar mais de 3 dias
        if ($diasRestantes > 3) {
            echo "<a href='AlterarReserva.html?id=$id'><button type='button' class='sec'>Alterar</button></a> ";
        } else {
            echo "<button type='button' class='sec' disabled title='Alteração permitida apenas com mais de 3 dias de antecedência'>Alterar</button> ";
        }

        echo "<button type='button' class='perigo' onclick=\"CancelarReserva($id)\">Cancelar</button>";
    } else {
        echo "<span class='msg-erro'>Cancelada</span>";
    }

    echo "</td>";
    echo "</tr>";
}
