<?php
require_once "../conexao.php";

if (($_SESSION["perfil"] ?? "") != "ADMIN") {
    die("Acesso restrito ao administrador.");
}

$quartoFiltro = trim($_GET["quarto"] ?? "");

if ($quartoFiltro != "") {
    $stmt = $pdo->prepare("SELECT * FROM cama WHERE nome_quarto = ? ORDER BY id");
    $stmt->execute([$quartoFiltro]);
} else {
    $stmt = $pdo->query("SELECT * FROM cama ORDER BY nome_quarto, id");
}

while ($c = $stmt->fetch()) {
    $id = htmlspecialchars($c["id"]);
    $idUrl = urlencode($c["id"]);
    $quarto = htmlspecialchars($c["nome_quarto"]);
    $tipo = $c["tipo"];
    $posicao = $c["posicao"];
    $valor = number_format($c["valor"], 2, ",", ".");
    $status = $c["status"];

    echo "<tr>";
    echo "<td><strong>$id</strong></td>";
    echo "<td>$quarto</td>";
    echo "<td>$tipo</td>";
    echo "<td>$posicao</td>";
    echo "<td>R$ $valor</td>";
    echo "<td><span class='etiqueta'>$status</span></td>";
    echo "<td>
            <a href='AlterarCama.html?id=$idUrl'><button type='button' class='sec'>Alterar</button></a>
            <button type='button' class='perigo' onclick=\"ExcluirCama('$id')\">Excluir</button>
          </td>";
    echo "</tr>";
}