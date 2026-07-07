<?php
// api_admin.php
session_start();
require "db.php";
header("Content-Type: application/json");

// Only 'login' action supported here
$action = $_GET['action'] ?? '';

if ($action === "login") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        echo json_encode(["success" => false, "message" => "Missing username or password"]);
        exit;
    }

    // We assume admin passwords are stored as MD5 in your DB (legacy). If you want bcrypt, update DB and use password_verify.
    $passHash = md5($password);

    $stmt = $conn->prepare("SELECT id, username FROM admin_users WHERE username = ? AND password = ? LIMIT 1");
    $stmt->bind_param("ss", $username, $passHash);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        // Store admin session
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_username'] = $row['username'];
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Invalid login"]);
    }
    $stmt->close();
    exit;
}

echo json_encode(["success" => false, "message" => "Invalid admin action"]);
