<?php
// api.php — BloodLife Backend (Secured)
// All user input uses prepared statements. No raw string interpolation in queries.

header("Content-Type: application/json");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");

// Allow same-origin AJAX only (tighten as needed)
// header("Access-Control-Allow-Origin: https://yourdomain.com");

require "db.php";
require "mail_config.php";
session_start();

// Regenerate session ID periodically to prevent fixation
if (!isset($_SESSION['_init'])) {
    session_regenerate_id(true);
    $_SESSION['_init'] = true;
}

$action = $_REQUEST['action'] ?? '';

function json_out(array $arr): void {
    echo json_encode($arr);
    exit;
}

// Sanitize string for output (XSS protection)
function safe(string $val): string {
    return htmlspecialchars(strip_tags(trim($val)), ENT_QUOTES, 'UTF-8');
}

function requireAdmin(): void {
    if (!isset($_SESSION['admin_id'])) {
        json_out(["success" => false, "message" => "Unauthorized"]);
    }
}

switch ($action) {

    // ──────────────────────────────────────────────────
    // 1) REGISTER DONOR (public)
    // ──────────────────────────────────────────────────
    case "registerDonor": {
        $user_id = safe($_POST['user_id'] ?? '');
        $name    = safe($_POST['name']    ?? '');
        $email   = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $blood   = safe($_POST['blood_group'] ?? '');
        $contact = safe($_POST['contact']    ?? '');
        $loc     = safe($_POST['location']   ?? '');

        $allowed_blood = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];

        if (!$name || !$email || !in_array($blood, $allowed_blood) || !$contact || !$loc) {
            json_out(["success" => false, "message" => "All fields are required and must be valid."]);
        }

        // Duplicate check by email OR phone
        $chk = $conn->prepare("SELECT id FROM donors WHERE email = ? OR contact = ? LIMIT 1");
        $chk->bind_param("ss", $email, $contact);
        $chk->execute();
        if ($chk->get_result()->fetch_assoc()) {
            json_out(["success" => false, "message" => "A donor with this email or phone is already registered."]);
        }
        $chk->close();

        $stmt = $conn->prepare(
            "INSERT INTO donors (user_id, name, email, blood_group, contact, location, verified)
             VALUES (?, ?, ?, ?, ?, ?, 0)"
        );
        $stmt->bind_param("ssssss", $user_id, $name, $email, $blood, $contact, $loc);
        $ok = $stmt->execute();
        $stmt->close();

        if ($ok) {
            sendMail(
                $email,
                "Welcome to BloodLife – Verification Pending",
                "<h2>Welcome to BloodLife ❤️</h2>
                 <p>Thank you for registering as a blood donor, <strong>{$name}</strong>.</p>
                 <p>Your profile is under admin verification. You will receive another email once approved.</p>
                 <b>– BloodLife Team</b>"
            );
            json_out(["success" => true]);
        } else {
            json_out(["success" => false, "message" => "Registration failed. Please try again."]);
        }
    } break;

    // ──────────────────────────────────────────────────
    // 2) SUBMIT URGENT REQUEST (public)
    // ──────────────────────────────────────────────────
    case "submitRequest": {
        $req_id  = safe($_POST['requester_id'] ?? 'guest_' . time());
        $entity  = safe($_POST['entity']       ?? '');
        $blood   = safe($_POST['blood_group']  ?? '');
        $qty     = intval($_POST['quantity']   ?? 0);
        $loc     = safe($_POST['location']     ?? '');
        $email   = filter_var($_POST['email']  ?? '', FILTER_VALIDATE_EMAIL);
        $contact = safe($_POST['phone']        ?? '');

        $allowed_blood = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];

        if (!$entity || !in_array($blood, $allowed_blood) || $qty < 1 || !$loc || !$email || !$contact) {
            json_out(["success" => false, "message" => "All fields are required and must be valid."]);
        }

        $stmt = $conn->prepare(
            "INSERT INTO urgent_requests
             (requester_id, entity, blood_group, quantity, location, email, contact, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')"
        );
        $stmt->bind_param("sssssss", $req_id, $entity, $blood, $qty, $loc, $email, $contact);
        $ok = $stmt->execute();
        $stmt->close();

        if ($ok) {
            sendMail(
                $email,
                "Blood Request Received – BloodLife",
                "<h3>We have received your blood request 🩸</h3>
                 <p>Our team is now matching available donors for <strong>{$blood}</strong>.</p>
                 <p>Please stay reachable on <strong>{$contact}</strong>.</p>
                 <b>– BloodLife Team</b>"
            );
            json_out(["success" => true]);
        } else {
            json_out(["success" => false, "message" => "Request submission failed."]);
        }
    } break;

    // ──────────────────────────────────────────────────
    // 3) SEARCH DONORS (public — returns verified only)
    // ──────────────────────────────────────────────────
    case "searchDonors": {
        $blood = safe($_GET['blood_group'] ?? '');
        $loc   = safe($_GET['location']   ?? '');

        $allowed_blood = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];

        $where = ["verified = 1"];
        $params = [];
        $types = "";

        if ($blood && in_array($blood, $allowed_blood)) {
            $where[] = "blood_group = ?";
            $params[] = &$blood;
            $types .= "s";
        }
        if ($loc) {
            $locLike = "%{$loc}%";
            $where[] = "location LIKE ?";
            $params[] = &$locLike;
            $types .= "s";
        }

        $sql = "SELECT id, name, blood_group, contact, location FROM donors WHERE "
             . implode(" AND ", $where)
             . " ORDER BY name ASC LIMIT 50";

        $stmt = $conn->prepare($sql);
        if ($types) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        // Mask partial contact for privacy
        $data = array_map(function($d) {
            $d['contact'] = substr($d['contact'], 0, 6) . '****';
            return $d;
        }, $data);

        json_out(["success" => true, "data" => $data]);
    } break;

    // ──────────────────────────────────────────────────
    // 4) GET PENDING DONORS (admin)
    // ──────────────────────────────────────────────────
    case "getPendingDonors": {
        requireAdmin();
        $stmt = $conn->prepare(
            "SELECT id, user_id, name, blood_group, contact, location, created_at
             FROM donors WHERE verified = 0 ORDER BY created_at DESC"
        );
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        json_out(["success" => true, "data" => $data]);
    } break;

    // ──────────────────────────────────────────────────
    // 5) VERIFY DONOR (admin)
    // ──────────────────────────────────────────────────
    case "verifyDonor": {
        requireAdmin();
        $id = intval($_POST['donor_id'] ?? 0);
        if ($id <= 0) json_out(["success" => false, "message" => "Invalid donor ID"]);

        $get = $conn->prepare("SELECT name, email FROM donors WHERE id = ? LIMIT 1");
        $get->bind_param("i", $id);
        $get->execute();
        $donor = $get->get_result()->fetch_assoc();
        $get->close();
        if (!$donor) json_out(["success" => false, "message" => "Donor not found"]);

        $stmt = $conn->prepare("UPDATE donors SET verified = 1 WHERE id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();

        if ($ok) {
            sendMail(
                $donor['email'],
                "Donor Approved – BloodLife 🎉",
                "<h2>Congratulations {$donor['name']}!</h2>
                 <p>Your donor profile has been verified. You are now eligible to donate blood.</p>
                 <b>Thank you for saving lives ❤️</b>"
            );
            json_out(["success" => true]);
        } else {
            json_out(["success" => false, "message" => "Verification failed"]);
        }
    } break;

    // ──────────────────────────────────────────────────
    // 6) REJECT / DELETE DONOR (admin)
    // ──────────────────────────────────────────────────
    case "rejectDonor": {
        requireAdmin();
        $id = intval($_POST['donor_id'] ?? 0);
        if ($id <= 0) json_out(["success" => false, "message" => "Invalid donor ID"]);

        $stmt = $conn->prepare("DELETE FROM donors WHERE id = ? AND verified = 0");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        json_out(["success" => (bool)$ok]);
    } break;

    // ──────────────────────────────────────────────────
    // 7) GET ALL URGENT REQUESTS (admin)
    // ──────────────────────────────────────────────────
    case "getAllRequests": {
        requireAdmin();
        $stmt = $conn->prepare("SELECT * FROM urgent_requests ORDER BY created_at DESC");
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        json_out(["success" => true, "data" => $data]);
    } break;

    // ──────────────────────────────────────────────────
    // 8) MATCH REQUEST (admin)
    // ──────────────────────────────────────────────────
    case "matchRequest": {
        requireAdmin();
        $reqId = intval($_POST['request_id'] ?? 0);
        if ($reqId <= 0) json_out(["success" => false, "message" => "Invalid request_id"]);

        $stmt = $conn->prepare("SELECT id, blood_group FROM urgent_requests WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $reqId);
        $stmt->execute();
        $req = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$req) json_out(["success" => false, "message" => "Request not found"]);

        $reqBlood = $req['blood_group'];

        $stmt = $conn->prepare(
            "SELECT id, user_id, name FROM donors
             WHERE blood_group = ? AND verified = 1
             ORDER BY created_at ASC LIMIT 1"
        );
        $stmt->bind_param("s", $reqBlood);
        $stmt->execute();
        $donor = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$donor) {
            $upd = $conn->prepare("UPDATE urgent_requests SET status = 'Unmatched' WHERE id = ?");
            $upd->bind_param("i", $reqId);
            $upd->execute();
            $upd->close();
            json_out(["success" => false, "message" => "No matching donor available"]);
        }

        $upd = $conn->prepare(
            "UPDATE urgent_requests SET status='Matched', matched_donor_id=?, matched_donor_name=? WHERE id=?"
        );
        $upd->bind_param("ssi", $donor['user_id'], $donor['name'], $reqId);
        $ok = $upd->execute();
        $upd->close();

        json_out(["success" => (bool)$ok, "message" => "Matched with donor: " . $donor['name']]);
    } break;

    // ──────────────────────────────────────────────────
    // 9) CONTACT FORM (public)
    // ──────────────────────────────────────────────────
    case "contact": {
        $name    = safe($_POST['name']    ?? '');
        $email   = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $subject = safe($_POST['subject'] ?? '');
        $msg     = safe($_POST['message'] ?? '');

        if (!$name || !$email || !$subject || !$msg) {
            json_out(["success" => false, "message" => "All fields are required."]);
        }

        $stmt = $conn->prepare(
            "INSERT INTO contact_messages (name, email, subject, message, created_at)
             VALUES (?, ?, ?, ?, NOW())"
        );
        $stmt->bind_param("ssss", $name, $email, $subject, $msg);
        $ok = $stmt->execute();
        $stmt->close();
        json_out(["success" => (bool)$ok]);
    } break;

    // ──────────────────────────────────────────────────
    // 10) ADD CAMP (admin)
    // ──────────────────────────────────────────────────
    case "addCamp": {
        requireAdmin();

        $title  = safe($_POST['title']       ?? '');
        $desc   = safe($_POST['description'] ?? '');
        $date   = safe($_POST['date']        ?? '');
        $loc    = safe($_POST['location']    ?? '');

        if (!$title || !$desc || !$date || !$loc) {
            json_out(["success" => false, "message" => "All camp fields are required."]);
        }

        $photoName = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $allowed_ext = ['jpg','jpeg','png','webp'];
            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed_ext)) {
                json_out(["success" => false, "message" => "Invalid image format. Use JPG, PNG, or WEBP."]);
            }
            $uploadDir = __DIR__ . "/uploads";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $photoName = time() . "_" . bin2hex(random_bytes(6)) . "." . $ext;
            if (!move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . "/" . $photoName)) {
                json_out(["success" => false, "message" => "Failed to save photo."]);
            }
        }

        $stmt = $conn->prepare(
            "INSERT INTO camps (title, description, date, location, photo, created_at)
             VALUES (?, ?, ?, ?, ?, NOW())"
        );
        $stmt->bind_param("sssss", $title, $desc, $date, $loc, $photoName);
        $ok = $stmt->execute();
        $stmt->close();

        json_out(["success" => (bool)$ok, "message" => $ok ? "Camp added successfully" : "Database error"]);
    } break;

    // ──────────────────────────────────────────────────
    // 11) GET CAMPS (public)
    // ──────────────────────────────────────────────────
    case "getCamps": {
        $stmt = $conn->prepare(
            "SELECT id, title, description, date, location, photo
             FROM camps ORDER BY date ASC"
        );
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        json_out(["success" => true, "data" => $data]);
    } break;

    // ──────────────────────────────────────────────────
    // 12) REMOVE CAMP (admin)
    // ──────────────────────────────────────────────────
    case "removeCamp": {
        requireAdmin();
        $campId = intval($_POST['camp_id'] ?? 0);
        if ($campId <= 0) json_out(["success" => false, "message" => "Invalid camp_id"]);

        $stmt = $conn->prepare("SELECT photo FROM camps WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $campId);
        $stmt->execute();
        $camp = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$camp) json_out(["success" => false, "message" => "Camp not found"]);

        $stmt = $conn->prepare("DELETE FROM camps WHERE id = ?");
        $stmt->bind_param("i", $campId);
        $ok = $stmt->execute();
        $stmt->close();
        if (!$ok) json_out(["success" => false, "message" => "Delete failed"]);

        if ($camp['photo']) {
            $path = __DIR__ . "/uploads/" . $camp['photo'];
            if (file_exists($path)) @unlink($path);
        }
        json_out(["success" => true, "message" => "Camp removed"]);
    } break;

    // ──────────────────────────────────────────────────
    // 13) DASHBOARD STATS (admin)
    // ──────────────────────────────────────────────────
    case "getDashboardStats": {
        requireAdmin();
        $stats = [];

        $r = $conn->query("SELECT COUNT(*) as c FROM donors WHERE verified = 1");
        $stats['total_donors'] = (int)$r->fetch_assoc()['c'];

        $r = $conn->query("SELECT COUNT(*) as c FROM urgent_requests WHERE status = 'Pending'");
        $stats['pending_requests'] = (int)$r->fetch_assoc()['c'];

        $r = $conn->query("SELECT COUNT(*) as c FROM urgent_requests WHERE status = 'Matched'");
        $stats['matched_requests'] = (int)$r->fetch_assoc()['c'];

        $r = $conn->query("SELECT COUNT(*) as c FROM camps");
        $stats['active_camps'] = (int)$r->fetch_assoc()['c'];

        $r = $conn->query("SELECT COUNT(*) as c FROM donors WHERE verified = 0");
        $stats['pending_donors'] = (int)$r->fetch_assoc()['c'];

        $r = $conn->query("SELECT COUNT(*) as c FROM contact_messages");
        $stats['total_messages'] = (int)$r->fetch_assoc()['c'];

        json_out(["success" => true, "data" => $stats]);
    } break;

    // ──────────────────────────────────────────────────
    // 14) REGISTER FOR CAMP (public)
    // ──────────────────────────────────────────────────
    case "registerForCamp": {
        $campId  = intval($_POST['camp_id']   ?? 0);
        $name    = safe($_POST['name']        ?? '');
        $email   = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $phone   = safe($_POST['phone']       ?? '');
        $blood   = safe($_POST['blood_group'] ?? '');
        $age     = intval($_POST['age']       ?? 0);
        $message = safe($_POST['message']     ?? '');

        $allowed_blood = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];

        if ($campId <= 0 || !$name || !$email || !$phone || !in_array($blood, $allowed_blood) || $age < 18 || $age > 65) {
            json_out(["success" => false, "message" => "All fields are required. Age must be 18–65."]);
        }

        // Verify camp exists
        $chk = $conn->prepare("SELECT id, title FROM camps WHERE id = ? LIMIT 1");
        $chk->bind_param("i", $campId);
        $chk->execute();
        $campRow = $chk->get_result()->fetch_assoc();
        $chk->close();
        if (!$campRow) json_out(["success" => false, "message" => "Camp not found"]);

        // Prevent duplicate registration
        $dup = $conn->prepare("SELECT id FROM camp_registrations WHERE camp_id = ? AND email = ? LIMIT 1");
        $dup->bind_param("is", $campId, $email);
        $dup->execute();
        if ($dup->get_result()->fetch_assoc()) {
            json_out(["success" => false, "message" => "You are already registered for this camp."]);
        }
        $dup->close();

        $stmt = $conn->prepare(
            "INSERT INTO camp_registrations (camp_id, name, email, phone, blood_group, age, message)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("issssis", $campId, $name, $email, $phone, $blood, $age, $message);
        $ok = $stmt->execute();
        $stmt->close();

        if ($ok) {
            sendMail(
                $email,
                "Camp Registration Confirmed – BloodLife 🩸",
                "<h2>Registration Confirmed ✅</h2>
                 <p>Dear <strong>{$name}</strong>,</p>
                 <p>You're registered for: <strong>{$campRow['title']}</strong>.</p>
                 <p>Please carry a valid ID on the day. Minimum age 18, weight 50kg.</p>
                 <b>– BloodLife Team</b>"
            );
        }

        json_out([
            "success" => (bool)$ok,
            "message" => $ok ? "Registered successfully! Check your email." : "Registration failed."
        ]);
    } break;

    // ──────────────────────────────────────────────────
    // 15) GET CAMP REGISTRATIONS (admin)
    // ──────────────────────────────────────────────────
    case "getCampRegistrations": {
        requireAdmin();
        $campId = intval($_REQUEST['camp_id'] ?? 0);
        if ($campId <= 0) json_out(["success" => false, "message" => "Invalid camp_id"]);

        $stmt = $conn->prepare(
            "SELECT id, name, email, phone, blood_group, age, message, registered_at
             FROM camp_registrations WHERE camp_id = ? ORDER BY registered_at DESC"
        );
        $stmt->bind_param("i", $campId);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        json_out(["success" => true, "data" => $data]);
    } break;

    // ──────────────────────────────────────────────────
    // 16) GET CONTACT MESSAGES (admin)
    // ──────────────────────────────────────────────────
    case "getContactMessages": {
        requireAdmin();
        $stmt = $conn->prepare(
            "SELECT id, name, email, subject, message, created_at
             FROM contact_messages ORDER BY created_at DESC"
        );
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        json_out(["success" => true, "data" => $data]);
    } break;

    default:
        json_out(["success" => false, "message" => "Invalid action"]);
}