<?php
// api/submit.php — accepts a new inquiry from the public contact form,
// inserts it into the submissions table, and emails a notification.
// No password required here, same as the public form itself being open
// to anyone.

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/mail.php';

send_cors_headers();
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);

$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');

if ($name === '' || $email === '') {
    http_response_code(400);
    echo json_encode(["error" => "Name and email are required"]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["error" => "Please provide a valid email address"]);
    exit;
}

$organization = trim($input['organization'] ?? '');
$phone = trim($input['phone'] ?? '');
$subject = trim($input['subject'] ?? '');
$message = trim($input['message'] ?? '');

$conn = get_db_connection();

$stmt = $conn->prepare(
    "INSERT INTO submissions (name, organization, email, phone, subject, message)
     VALUES (?, ?, ?, ?, ?, ?)"
);

if ($stmt === false) {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $conn->error]);
    exit;
}

$stmt->bind_param("ssssss", $name, $organization, $email, $phone, $subject, $message);

if ($stmt->execute()) {
    try {
        send_inquiry_notification([
            'name' => $name,
            'organization' => $organization,
            'email' => $email,
            'phone' => $phone,
            'subject' => $subject,
            'message' => $message,
        ]);
    } catch (\Throwable $mailError) {
        // Never fail the submission just because the notification email
        // didn't send — the inquiry is already safely in the database.
        error_log('REGALFRONT notification email failed: ' . $mailError->getMessage());
    }
    echo json_encode(["success" => true]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Could not save submission"]);
}

$stmt->close();
$conn->close();
