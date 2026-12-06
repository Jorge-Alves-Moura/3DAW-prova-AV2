<?php
require_once "../conexao.php";

if (($_SESSION["perfil"] ?? "") != "ADMIN") {
    die("Acesso restrito ao administrador.");
}

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET["id"])) {
    header("Content-Type: application/json; charset=utf-8");
    $id = intval($_GET["id"]);
    $stmt = $pdo->prepare("SELECT * FROM usuario WHERE id = ?");
    $stmt->execute([$id]);
    $dados = $stmt->fetch();

    if ($dados) {
        echo json_encode([
            "encontrado" => true,
            "perfil" => $dados["perfil"],
            "nome" => $dados["nome"],
            "email" => $dados["email"],
            "tipo_documento" => $dados["tipo_documento"],
            "numero_documento" => $dados["numero_documento"],
            "telefone" => $dados["telefone"]
        ]);
    } else {
        echo json_encode(["encontrado" => false]);
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id     = intval($_POST["id"] ?? 0);
    $perfil = $_POST["perfil"] ?? "CLIENTE";
    $nome   = trim($_POST["nome"] ?? "");
    $email  = trim($_POST["email"] ?? "");
    $senha  = $_POST["senha"] ?? "";
    $tipo   = ($perfil == "CLIENTE") ? ($_POST["tipo_documento"] ?? "CPF") : null;
    $doc    = ($perfil == "CLIENTE") ? trim($_POST["numero_documento"] ?? "") : null;
    $tel    = trim($_POST["telefone"] ?? "");

    try {
        if ($senha != "") {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE usuario SET perfil=?, nome=?, email=?, senha=?, tipo_documento=?, numero_documento=?, telefone=? WHERE id=?");
            $stmt->execute([$perfil, $nome, $email, $hash, $tipo, $doc, $tel, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE usuario SET perfil=?, nome=?, email=?, tipo_documento=?, numero_documento=?, telefone=? WHERE id=?");
            $stmt->execute([$perfil, $nome, $email, $tipo, $doc, $tel, $id]);
        }
        echo "Alteração bem sucedida";
    } catch (PDOException $e) {
        echo "Erro ao alterar usuário: " . $e->getMessage();
    }
}