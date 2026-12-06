<?php
require_once "../conexao.php";

if (($_SESSION["perfil"] ?? "") != "ADMIN") {
    die("Acesso restrito ao administrador.");
}

$stmt = $pdo->query("SELECT * FROM usuario ORDER BY nome ASC");

while ($u = $stmt->fetch()) {
    $id = $u["id"];
    $perfil = htmlspecialchars($u["perfil"]);
    $nome = htmlspecialchars($u["nome"]);
    $email = htmlspecialchars($u["email"]);
    $doc = ($u["perfil"] == "CLIENTE") ? htmlspecialchars($u["tipo_documento"] . ": " . $u["numero_documento"]) : "—";
    $tel = htmlspecialchars($u["telefone"] ?? "");

    echo "<tr>";
    echo "<td>$id</td>";
    echo "<td>$perfil</td>";
    echo "<td>$nome</td>";
    echo "<td>$email</td>";
    echo "<td>$doc</td>";
    echo "<td>$tel</td>";
    echo "<td>";
    echo "<a href='AlterarUsuario.html?id=$id'><button type='button' class='sec'>Alterar</button></a> ";
    echo "<button type='button' class='perigo' onclick=\"ExcluirUsuario($id)\">Excluir</button>";
    echo "</td>";
    echo "</tr>";
}