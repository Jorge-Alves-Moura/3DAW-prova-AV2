<?php
require_once "../conexao.php";

if (($_SESSION["perfil"] ?? "") != "ADMIN") {
    die("Acesso restrito ao administrador.");
}

$sql = "SELECT q.*,
        (SELECT COUNT(*) FROM cama c WHERE c.nome_quarto = q.nome) AS total_camas,
        (SELECT COUNT(*) FROM cama c WHERE c.nome_quarto = q.nome AND c.status = 'ATIVA') AS camas_ativas
        FROM quarto q ORDER BY q.nome";
$stmt = $pdo->query($sql);

while ($q = $stmt->fetch()) {
    $nome = htmlspecialchars($q["nome"]);
    $nomeUrl = urlencode($q["nome"]);
    $cap = $q["capacidade"];
    $totalCamas = $q["total_camas"];
    $ativas = $q["camas_ativas"];
    $banheiro = $q["tem_banheiro"] ? "Sim" : "Não";
    $sol = $q["incidencia_sol"];
    $desc = htmlspecialchars($q["descricao"] ?? "");

    echo "<tr>";
    echo "<td><strong>$nome</strong></td>";
    echo "<td>$cap vagas ($totalCamas cadastradas / $ativas ativas)</td>";
    echo "<td>$banheiro</td>";
    echo "<td>$sol</td>";
    echo "<td>$desc</td>";
    echo "<td>
            <a href='../camas/ListarCamas.html?quarto=$nomeUrl'><button type='button'>Gerir Camas</button></a>
            <a href='AlterarQuarto.html?nome=$nomeUrl'><button type='button' class='sec'>Alterar</button></a>
            <button type='button' class='perigo' onclick=\"ExcluirQuarto('$nome')\">Excluir</button>
          </td>";
    echo "</tr>";
}