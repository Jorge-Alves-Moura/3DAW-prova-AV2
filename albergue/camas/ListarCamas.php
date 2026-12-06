<?php
require_once "../conexao.php";

$stmt = $pdo->query("SELECT * FROM cama ORDER BY nome_quarto, id ASC");

while ($c = $stmt->fetch()) {
    $id = htmlspecialchars($c["id"]);
    $idUrl = urlencode($c["id"]);
    $quarto = htmlspecialchars($c["nome_quarto"]);
    $tipo = htmlspecialchars($c["tipo"]);
    $pos = htmlspecialchars($c["posicao"]);
    $valor = "R$ " . number_format($c["valor"], 2, ",", ".");
    $status = htmlspecialchars($c["status"]);
    $obs = htmlspecialchars($c["observacoes"] ?? "");

    echo "<tr>";
    echo "<td>$id</td>";
    echo "<td>$quarto</td>";
    echo "<td>$tipo</td>";
    echo "<td>$pos</td>";
    echo "<td>$valor</td>";
    echo "<td>$status</td>";
    echo "<td>$obs</td>";
    echo "<td>";
    echo "<a href='AlterarCama.html?id=$idUrl'><button type='button' class='sec'>Alterar</button></a> ";
    echo "<button type='button' class='perigo' onclick=\"ExcluirCama('$id')\">Excluir</button>";
    echo "</td>";
    echo "</tr>";
}