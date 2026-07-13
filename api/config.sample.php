<?php
// TEMPLATE — copy this file to config.php (same folder), fill in real
// values below, then upload config.php to your server. config.php is
// gitignored on purpose: it holds real credentials and must never be
// committed or pushed to GitHub.

// Fill these in with the values Plesk shows you after creating a database
// and a database user (Websites & Domains > Databases > your DB).
$DB_HOST = "localhost";           // usually "localhost" on shared hosting
$DB_NAME = "your_database_name";  // e.g. regalefr_regalfront
$DB_USER = "your_database_user";  // e.g. regalefr_admin
$DB_PASS = "your_database_password";

// Staff login: SHA-256 hash of the password used to view submissions.
// Don't use the default below in production — generate your own using
// generate_hash.php (upload it, visit it once in your browser with
// ?password=..., copy the hash here, then delete generate_hash.php).
// The default hash here corresponds to "regalfront2026", for local testing only.
define("STAFF_PASSWORD_HASH", "364f160450a936ef77a3eb5dbd168cd362f4866ed8d81368e8d6c69992083489");

// Email notifications — sent via the REGALFRONT email account's own SMTP
// server whenever a new inquiry is submitted. These are the same
// credentials from the Ethio Telecom "email service setup" message.
// Leave SMTP_HOST empty ("") to disable notifications entirely.
define("SMTP_HOST", "213.55.96.132");           // "Outgoing Mail Server IP" from the setup email
define("SMTP_PORT", 587);                        // try 587 first; if it fails, try 465 (see note below)
define("SMTP_SECURE", "tls");                    // use "tls" for port 587, "ssl" for port 465
define("SMTP_USER", "admin@regalefrontconsultancyplc.et");
define("SMTP_PASS", "your_email_account_password");
define("NOTIFY_EMAIL", "admin@regalefrontconsultancyplc.et"); // where new-inquiry alerts get sent

// Note on SMTP_PORT/SMTP_SECURE: Ethio Telecom's setup email didn't specify
// a port. 587 + "tls" (STARTTLS) is the most common setup and the best
// first try. If sending fails, the likely alternative is port 465 with
// SMTP_SECURE set to "ssl". Ask Ethio Telecom support for the exact
// outgoing mail port if both fail, or check the settings your email
// client (Outlook, phone mail app, etc.) uses if you've already set one up.

function get_db_connection() {
    global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS;
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    if ($conn->connect_error) {
        http_response_code(500);
        header("Content-Type: application/json");
        echo json_encode(["error" => "Database connection failed"]);
        exit;
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}

// CORS: allows the site (and local dev on your laptop) to call these
// endpoints. Tighten $allowed_origins once the site is live if you want.
function send_cors_headers() {
    $allowed_origins = [
        "https://regalefrontconsultancyplc.et",
        "https://www.regalefrontconsultancyplc.et",
        "http://localhost:5173",
    ];
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if (in_array($origin, $allowed_origins, true)) {
        header("Access-Control-Allow-Origin: $origin");
    }
    header("Access-Control-Allow-Methods: POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, X-Staff-Password");
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
}
