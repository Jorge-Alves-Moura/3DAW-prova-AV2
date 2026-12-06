<?php
require_once "../conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'GET' && ($_GET["acao"] ?? "") == "buscar") {
    $data = $_GET["data_inicio"] ?? "";
    $dias = intval($_GET["dias"] ?? 1);
    $banheiro = $_GET["banheiro"] ?? "";

    if ($data == "" || $dias < 1) {
        echo "<tr><td colspan='8'>Informe a data de entrada e a quantidade de dias.</td></tr>";
        exit;
    }

    $inicio = $data . " 12:00:00";
    $fim    = date("Y-m-d", strtotime("$data +$dias days")) . " 12:00:00";

    $sql = "SELECT c.*, q.capacidade, q.tem_banheiro, q.incidencia_sol,
                   (c.status = 'ATIVA' AND NOT EXISTS (
                       SELECT 1 FROM reserva r
                       WHERE r.id_cama = c.id AND r.status_reserva = 'CONFIRMADA'
                         AND r.data_inicio < ? AND r.data_fim > ?
                   )) AS livre
            FROM cama c JOIN quarto q ON q.nome = c.nome_quarto";
    $params = [$fim, $inicio];

    if ($banheiro === "0" || $banheiro === "1") {
        $sql .= " WHERE q.tem_banheiro = ?";
        $params[] = intval($banheiro);
    }
    $sql .= " ORDER BY c.nome_quarto, c.id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    while ($c = $stmt->fetch()) {
        $id = htmlspecialchars($c["id"]);
        $quarto = htmlspecialchars($c["nome_quarto"]);
        $ban = ($c["tem_banheiro"] == 1) ? "Com banheiro" : "Sem banheiro";
        $infoQuarto = "$quarto ({$c['capacidade']} vagas, $ban, {$c['incidencia_sol']}) " .
                      "<button type='button' class='sec' onclick=\"MarcarQuarto('$quarto')\">Quarto inteiro</button>";
        $valor = "R$ " . number_format($c["valor"], 2, ",", ".");
        $livre = ($c["livre"] == 1);
        $chk = $livre ? "<input type='checkbox' class='chkCama' data-quarto='$quarto' value='$id'>" : "—";
        $statusTxt = $livre ? "Livre" : "Indisponível";

        echo "<tr class='" . ($livre ? "" : "ocupada") . "'>";
        echo "<td>$chk</td>";
        echo "<td>$id</td>";
        echo "<td>$infoQuarto</td>";
        echo "<td>{$c['tipo']}</td>";
        echo "<td>{$c['posicao']}</td>";
        echo "<td>" . htmlspecialchars($c["observacoes"] ?? "") . "</td>";
        echo "<td>$valor</td>";
        echo "<td>$statusTxt</td>";
        echo "</tr>";
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_usuario = $_SESSION["id_usuario"] ?? 0;
    if ($id_usuario == 0) {
        echo "Erro: Faça login antes de reservar.";
        exit;
    }

    $data  = $_POST["data_inicio"] ?? "";
    $dias  = intval($_POST["dias"] ?? 1);
    $camas = explode(",", $_POST["camas"] ?? "");
    $forma = $_POST["forma_pagamento"] ?? "CARTAO_CREDITO";
    $cartao = preg_replace("/\D/", "", $_POST["numero_cartao"] ?? "");
    $titular = trim($_POST["nome_titular"] ?? "");
    $parcelas = max(1, intval($_POST["parcelas"] ?? 1));

    if ($forma == "CARTAO_CREDITO" && (strlen($cartao) < 13 || $titular == "")) {
        echo "Erro: Preencha o número do cartão e o nome do titular.";
        exit;
    }

    $inicio = $data . " 12:00:00";
    $fim    = date("Y-m-d", strtotime("$data +$dias days")) . " 12:00:00";
    $codigo = "PED-" . date("ymdHis");

    $statusResPag = ($forma == "CHEGADA") ? "PENDENTE" : "PAGO";
    $statusPagTab = ($forma == "CHEGADA") ? "PENDENTE" : "APROVADO";
    $ultimos      = ($forma == "CARTAO_CREDITO") ? substr($cartao, -4) : null;

    $pdo->beginTransaction();
    try {
        foreach ($camas as $id_cama) {
            $id_cama = trim($id_cama);
            if ($id_cama == "") continue;

            // Verifica conflito de data
            $chk = $pdo->prepare("SELECT COUNT(*) FROM reserva WHERE id_cama=? AND status_reserva='CONFIRMADA' AND data_inicio < ? AND data_fim > ?");
            $chk->execute([$id_cama, $fim, $inicio]);
            if ($chk->fetchColumn() > 0) {
                throw new Exception("A cama $id_cama já foi reservada nesse período.");
            }

            $stVal = $pdo->prepare("SELECT valor FROM cama WHERE id = ?");
            $stVal->execute([$id_cama]);
            $total = $stVal->fetchColumn() * $dias;

            $pdo->prepare("INSERT INTO reserva (codigo_pedido, id_cama, id_usuario, data_inicio, data_fim, qtd_dias, status_reserva, status_pagamento) VALUES (?, ?, ?, ?, ?, ?, 'CONFIRMADA', ?)")
                ->execute([$codigo, $id_cama, $id_usuario, $inicio, $fim, $dias, $statusResPag]);
            $id_res = $pdo->lastInsertId();

            $pdo->prepare("INSERT INTO pagamento (id_reserva, forma_pagamento, parcelas, valor_total, ultimos_digitos, nome_titular, status) VALUES (?, ?, ?, ?, ?, ?, ?)")
                ->execute([$id_res, $forma, $parcelas, $total, $ultimos, $titular ?: null, $statusPagTab]);
        }
        $pdo->commit();
        echo "Reserva $codigo confirmada com sucesso!";
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Erro: " . $e->getMessage();
    }
}