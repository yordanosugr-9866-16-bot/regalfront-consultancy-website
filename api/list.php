<?php
// api/list.php — returns all submissions, but only if the correct staff
// password is sent with the request. Checked fresh on every call (no
// sessions/cookies involved, keeping this simple).

require_once __DIR__ . '/config.php';

send_cors_headers();
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);
$password = $input['password'] ?? '';

$providedHash = hash('sha256', $password);
if (!hash_equals(STAFF_PASSWORD_HASH, $providedHash)) {
    http_response_code(401);
    echo json_encode(["error" => "Incorrect password"]);
    exit;
}

$conn = get_db_connection();
$result = $conn->query("SELECT * FROM submissions ORDER BY received_at DESC");

if ($result === false) {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $conn->error]);
    exit;
}

$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}

echo json_encode(["submissions" => $rows]);

$conn->close();
