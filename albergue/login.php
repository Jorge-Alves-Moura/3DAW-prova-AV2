<?php
require_once "conexao.php";
header("Content-Type: application/json; charset=utf-8");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    $stmt = $pdo->prepare("SELECT * FROM usuario WHERE email = ?");
    $stmt->execute([$email]);
    $u = $stmt->fetch();

    if ($u && password_verify($senha, $u["senha"])) {
        $_SESSION["id_usuario"] = $u["id"];
        $_SESSION["nome"] = $u["nome"];
        $_SESSION["perfil"] = $u["perfil"];
        echo json_encode(["ok" => true, "perfil" => $u["perfil"]]);
    } else {
        echo json_encode(["ok" => false, "msg" => "E-mail ou senha incorretos."]);
    }
}