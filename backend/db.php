<?php
header("Content-Type: application/json; charset=utf-8");
try {
    $dbPath = realpath(__DIR__ . '/../database/ps5_control.sqlite');

    if (!$dbPath) {
        throw new Exception("SQLite file not found. Check path: backend/../database/ps5_control.sqlite");
    }

    $pdo = new PDO("sqlite:" . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "DB Error: " . $e->getMessage()
    ]);
    exit;
}
