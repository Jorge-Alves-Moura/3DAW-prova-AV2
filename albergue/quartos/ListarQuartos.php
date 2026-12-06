<?php
require_once "../conexao.php";

$stmt = $pdo->query("SELECT * FROM quarto ORDER BY nome ASC");

while ($q = $stmt->fetch()) {
    $nome = htmlspecialchars($q["nome"]);
    $nomeUrl = urlencode($q["nome"]);
    $cap = $q["capacidade"];
    $banheiro = ($q["tem_banheiro"] == 1) ? "Sim" : "Não";
    $sol = htmlspecialchars($q["incidencia_sol"]);
    $desc = htmlspecialchars($q["descricao"] ?? "");

    echo "<tr>";
    echo "<td>$nome</td>";
    echo "<td>$cap vagas</td>";
    echo "<td>$banheiro</td>";
    echo "<td>$sol</td>";
    echo "<td>$desc</td>";
    echo "<td>";
    echo "<a href='AlterarQuarto.html?nome=$nomeUrl'><button type='button' class='sec'>Alterar</button></a> ";
    echo "<button type='button' class='perigo' onclick=\"ExcluirQuarto('$nome')\">Excluir</button>";
    echo "</td>";
    echo "</tr>";
}