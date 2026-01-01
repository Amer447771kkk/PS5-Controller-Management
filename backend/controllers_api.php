<?php
header("Content-Type: application/json; charset=utf-8");
require_once __DIR__ . "/db.php";
$action = $_REQUEST["action"] ?? "";

try {

    if ($action === "list") {
        $stmt = $pdo->query("SELECT id, controller_name, color, `condition`, price, status FROM controllers ORDER BY id ASC");
        echo json_encode(["success" => true, "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        exit;
    }

    if ($action === "add") {
        $stmt = $pdo->prepare("INSERT INTO controllers (controller_name, color, `condition`, price, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST["controller_name"] ?? "",
            $_POST["color"] ?? "",
            $_POST["condition"] ?? "",
            $_POST["price"] ?? 0,
            $_POST["status"] ?? ""
        ]);
        echo json_encode(["success" => true, "message" => "Added"]);
        exit;
    }

    if ($action === "update") {
        $stmt = $pdo->prepare("UPDATE controllers SET controller_name=?, color=?, `condition`=?, price=?, status=? WHERE id=?");
        $stmt->execute([
            $_POST["controller_name"] ?? "",
            $_POST["color"] ?? "",
            $_POST["condition"] ?? "",
            $_POST["price"] ?? 0,
            $_POST["status"] ?? "",
            $_POST["id"] ?? 0
        ]);
        echo json_encode(["success" => true, "message" => "Updated"]);
        exit;
    }

    if ($action === "delete") {
        $stmt = $pdo->prepare("DELETE FROM controllers WHERE id=?");
        $stmt->execute([$_POST["id"] ?? 0]);
        echo json_encode(["success" => true, "message" => "Deleted"]);
        exit;
    }

    echo json_encode(["success" => false, "message" => "Invalid action"]);
    exit;

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "API Error: " . $e->getMessage()]);
    exit;
}
