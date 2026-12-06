<?php
require_once "../conexao.php";

$acao = $_REQUEST["acao"] ?? "";

if ($acao == "consultar") {
    $dataInicio = $_GET["data_inicio"] ?? "";
    $qtdDias = intval($_GET["qtd_dias"] ?? 1);
    $banheiro = $_GET["banheiro"] ?? "";

    if ($dataInicio == "" || $qtdDias < 1) {
        die("<p class='msg-erro'>Informe a data de entrada e a quantidade de dias.</p>");
    }

    if ($dataInicio < date("Y-m-d")) {
        die("<p class='msg-erro'>A data de entrada não pode estar no passado.</p>");
    }

    // Diárias sempre começam e terminam ao meio-dia
    $dtInicio = $dataInicio . " 12:00:00";
    $dtFim = date("Y-m-d", strtotime($dataInicio . " +$qtdDias days")) . " 12:00:00";

    echo "<p><strong>Período:</strong> Entrada em $dtInicio até Saída em $dtFim ($qtdDias diária(s))</p>";

    if ($banheiro === "0" || $banheiro === "1") {
        $stmtQuartos = $pdo->prepare("SELECT * FROM quarto WHERE tem_banheiro = ? ORDER BY nome");
        $stmtQuartos->execute([$banheiro]);
        $quartos = $stmtQuartos->fetchAll();
    } else {
        $quartos = $pdo->query("SELECT * FROM quarto ORDER BY nome")->fetchAll();
    }

    $solMap = ["MANHA" => "Sol da manhã", "TARDE" => "Sol da tarde", "SEM_SOL" => "Não pega sol"];
    $tipoMap = ["SOLTEIRO" => "Cama de solteiro", "BELICHE_SUPERIOR" => "Beliche (em cima)", "BELICHE_INFERIOR" => "Beliche (em baixo)"];
    $posMap = ["PERTO_JANELA" => "Perto da janela", "PERTO_PORTA" => "Perto da porta", "CENTRO" => "Centro do quarto"];

    $achou = false;

    foreach ($quartos as $q) {
        $nomeQuarto = $q["nome"];
        $banheiroTxt = $q["tem_banheiro"] ? "Com banheiro" : "Sem banheiro";
        $solTxt = $solMap[$q["incidencia_sol"]] ?? $q["incidencia_sol"];

        $stmtCamas = $pdo->prepare("SELECT * FROM cama WHERE nome_quarto = ? AND status = 'ATIVA' ORDER BY id");
        $stmtCamas->execute([$nomeQuarto]);
        $camas = $stmtCamas->fetchAll();

        $linhasHtml = "";

        foreach ($camas as $c) {
            $idCama = $c["id"];
            $stmtOcup = $pdo->prepare("
                SELECT COUNT(*) FROM reserva
                WHERE id_cama = ? AND status_reserva = 'CONFIRMADA'
                AND (data_inicio < ? AND data_fim > ?)
            ");
            $stmtOcup->execute([$idCama, $dtFim, $dtInicio]);

            // Só lista as vagas que estão disponíveis no período
            if ($stmtOcup->fetchColumn() > 0) continue;

            $totalCama = $c["valor"] * $qtdDias;
            $tipoTxt = $tipoMap[$c["tipo"]] ?? $c["tipo"];
            $posTxt = $posMap[$c["posicao"]] ?? $c["posicao"];
            $obs = htmlspecialchars($c["observacoes"] ?? "");

            $linhasHtml .= "<tr>";
            $linhasHtml .= "<td><input type='checkbox' name='camas[]' value='" . htmlspecialchars($idCama) . "' data-valor='$totalCama' onchange='AtualizarTotal()'></td>";
            $linhasHtml .= "<td><strong>" . htmlspecialchars($idCama) . "</strong></td>";
            $linhasHtml .= "<td>$tipoTxt</td>";
            $linhasHtml .= "<td>$posTxt</td>";
            $linhasHtml .= "<td>$obs</td>";
            $linhasHtml .= "<td>R$ " . number_format($c["valor"], 2, ",", ".") . " / dia</td>";
            $linhasHtml .= "<td><strong>R$ " . number_format($totalCama, 2, ",", ".") . "</strong></td>";
            $linhasHtml .= "</tr>";
        }

        if ($linhasHtml == "") continue;
        $achou = true;

        echo "<div class='quarto-card'>";
        echo "<h2>" . htmlspecialchars($nomeQuarto) . " <span class='etiqueta'>{$q['capacidade']} vagas</span> <span class='etiqueta'>$banheiroTxt</span> <span class='etiqueta'>$solTxt</span></h2>";
        if (!empty($q["descricao"])) {
            echo "<p>" . htmlspecialchars($q["descricao"]) . "</p>";
        }
        echo "<div class='tabela-rolagem'><table><thead><tr><th>Sel.</th><th>Vaga</th><th>Cama</th><th>Posição</th><th>Detalhes</th><th>Diária</th><th>Total ($qtdDias d)</th></tr></thead><tbody>$linhasHtml</tbody></table></div>";
        echo "</div>";
    }

    if (!$achou) {
        echo "<p class='msg-erro'>Nenhuma vaga disponível neste período.</p>";
    }
    exit;
}

if ($acao == "reservar") {
    $idUsuario = $_SESSION["id_usuario"] ?? 0;
    if ($idUsuario <= 0) {
        die("Faça login para concluir a reserva.");
    }

    $dataInicio = $_POST["data_inicio"] ?? "";
    $qtdDias = intval($_POST["qtd_dias"] ?? 1);
    $camas = $_POST["camas"] ?? [];
    $titular = trim($_POST["nome_titular"] ?? "");
    $numeroCartao = preg_replace('/\D/', '', $_POST["numero_cartao"] ?? "");
    $parcelas = max(1, intval($_POST["parcelas"] ?? 1));

    if ($dataInicio == "" || $qtdDias < 1 || empty($camas)) {
        die("Selecione a data, a quantidade de dias e pelo menos uma vaga.");
    }

    if ($dataInicio < date("Y-m-d")) {
        die("A data de entrada não pode estar no passado.");
    }

    // Pagamento somente por cartão de crédito
    if ($titular == "" || strlen($numeroCartao) < 13 || strlen($numeroCartao) > 19) {
        die("Preencha os dados válidos do cartão de crédito.");
    }

    $dtInicio = $dataInicio . " 12:00:00";
    $dtFim = date("Y-m-d", strtotime($dataInicio . " +$qtdDias days")) . " 12:00:00";
    $ultimosDigitos = substr($numeroCartao, -4);
    $codigoPedido = "P" . date("ymdHis") . strtoupper(substr(uniqid(), -4));

    try {
        $pdo->beginTransaction();

        foreach ($camas as $idCama) {
            $stmtCheck = $pdo->prepare("
                SELECT COUNT(*) FROM reserva
                WHERE id_cama = ? AND status_reserva = 'CONFIRMADA'
                AND (data_inicio < ? AND data_fim > ?)
            ");
            $stmtCheck->execute([$idCama, $dtFim, $dtInicio]);
            if ($stmtCheck->fetchColumn() > 0) {
                throw new Exception("A vaga $idCama acabou de ser reservada por outro cliente.");
            }

            $stmtVal = $pdo->prepare("SELECT valor FROM cama WHERE id = ? AND status = 'ATIVA'");
            $stmtVal->execute([$idCama]);
            $valorDiaria = $stmtVal->fetchColumn();
            if ($valorDiaria === false) {
                throw new Exception("A vaga $idCama não está disponível.");
            }

            $valorTotal = $valorDiaria * $qtdDias;

            $stmtRes = $pdo->prepare("
                INSERT INTO reserva (codigo_pedido, id_cama, id_usuario, data_inicio, data_fim, qtd_dias, status_reserva, status_pagamento)
                VALUES (?, ?, ?, ?, ?, ?, 'CONFIRMADA', 'PAGO')
            ");
            $stmtRes->execute([$codigoPedido, $idCama, $idUsuario, $dtInicio, $dtFim, $qtdDias]);
            $idReserva = $pdo->lastInsertId();

            $codTransacao = "CC_" . strtoupper(substr(uniqid(), -10));
            $stmtPag = $pdo->prepare("
                INSERT INTO pagamento (id_reserva, forma_pagamento, parcelas, valor_total, ultimos_digitos, nome_titular, codigo_transacao, status)
                VALUES (?, 'CARTAO_CREDITO', ?, ?, ?, ?, ?, 'APROVADO')
            ");
            $stmtPag->execute([$idReserva, $parcelas, $valorTotal, $ultimosDigitos, $titular, $codTransacao]);
        }

        $pdo->commit();
        echo "Reserva confirmada! Código do pedido: <strong>$codigoPedido</strong>";
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Erro: " . $e->getMessage();
    }
}
