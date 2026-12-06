<?php
require_once "conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome  = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = password_hash($_POST["senha"] ?? "", PASSWORD_DEFAULT);
    $tipo  = $_POST["tipo_documento"] ?? "CPF";
    $doc   = trim($_POST["numero_documento"] ?? "");
    $tel   = trim($_POST["telefone"] ?? "");

    try {
        $stmt = $pdo->prepare("INSERT INTO usuario (nome, email, senha, perfil, tipo_documento, numero_documento, telefone) VALUES (?, ?, ?, 'CLIENTE', ?, ?, ?)");
        $stmt->execute([$nome, $email, $senha, $tipo, $doc, $tel]);
        echo "Inclusão bem sucedida!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            echo "Erro: E-mail ou documento já cadastrado!";
        } else {
            echo "Erro ao cadastrar: " . $e->getMessage();
        }
    }
}