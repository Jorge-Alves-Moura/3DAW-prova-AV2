<?php
require_once "../conexao.php";

$perfil = $_SESSION["perfil"] ?? "";
$idUsuario = $_SESSION["id_usuario"] ?? 0;
if ($idUsuario <= 0) {
    die("Faça login para alterar a reserva.");
}

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET["id"])) {
    header("Content-Type: application/json; charset=utf-8");
    $id = intval($_GET["id"]);
    $stmt = $pdo->prepare("SELECT * FROM reserva WHERE id = ?");
    $stmt->execute([$id]);
    $dados = $stmt->fetch();

    if ($dados) {
        echo json_encode([
            "encontrado" => true,
            "data_inicio" => substr($dados["data_inicio"], 0, 10),
            "qtd_dias" => $dados["qtd_dias"]
        ]);
    } else {
        echo json_encode(["encontrado" => false]);
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id   = intval($_POST["id"] ?? 0);
    $data = $_POST["data_inicio"] ?? "";
    $dias = intval($_POST["dias"] ?? 1);

    $stmt = $pdo->prepare("SELECT r.*, c.valor FROM reserva r JOIN cama c ON c.id = r.id_cama WHERE r.id = ?");
    $stmt->execute([$id]);
    $r = $stmt->fetch();

    if (!$r || ($perfil != "ADMIN" && $r["id_usuario"] != $idUsuario) || $r["status_reserva"] != "CONFIRMADA") {
        echo "Erro: Reserva não encontrada ou já cancelada.";
        exit;
    }

    if (time() > strtotime($r["data_inicio"] . " -3 days")) {
        echo "Erro: Alteração permitida apenas até 3 dias antes do check-in.";
        exit;
    }

    if ($data == "" || $dias < 1 || $data < date("Y-m-d")) {
        echo "Erro: Informe uma data futura e pelo menos 1 diária.";
        exit;
    }

    $inicio = $data . " 12:00:00";
    $fim    = date("Y-m-d", strtotime("$data +$dias days")) . " 12:00:00";

    $chk = $pdo->prepare("SELECT COUNT(*) FROM reserva WHERE id_cama=? AND id<>? AND status_reserva='CONFIRMADA' AND data_inicio < ? AND data_fim > ?");
    $chk->execute([$r["id_cama"], $id, $fim, $inicio]);
    if ($chk->fetchColumn() > 0) {
        echo "Erro: A cama {$r['id_cama']} está ocupada neste novo período.";
        exit;
    }

    $pdo->prepare("UPDATE reserva SET data_inicio=?, data_fim=?, qtd_dias=? WHERE id=?")->execute([$inicio, $fim, $dias, $id]);
    $pdo->prepare("UPDATE pagamento SET valor_total=? WHERE id_reserva=?")->execute([$r["valor"] * $dias, $id]);

    echo "Alteração bem sucedida!";
}