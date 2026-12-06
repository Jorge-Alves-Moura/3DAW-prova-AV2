<?php
require_once "../conexao.php";

if (($_SESSION["perfil"] ?? "") != "ADMIN") {
    die("Acesso restrito ao administrador.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $perfil = $_POST["perfil"] ?? "CLIENTE";
    $nome   = trim($_POST["nome"] ?? "");
    $email  = trim($_POST["email"] ?? "");
    $senha  = password_hash($_POST["senha"] ?? "", PASSWORD_DEFAULT);
    $tipo   = ($perfil == "CLIENTE") ? ($_POST["tipo_documento"] ?? "CPF") : null;
    $doc    = ($perfil == "CLIENTE") ? trim($_POST["numero_documento"] ?? "") : null;
    $tel    = trim($_POST["telefone"] ?? "");

    try {
        $stmt = $pdo->prepare("INSERT INTO usuario (nome, email, senha, perfil, tipo_documento, numero_documento, telefone) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $email, $senha, $perfil, $tipo, $doc, $tel]);
        echo "Inclusão bem sucedida!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            echo "Erro: E-mail ou documento já cadastrado!";
        } else {
            echo "Erro ao incluir usuário: " . $e->getMessage();
        }
    }
}