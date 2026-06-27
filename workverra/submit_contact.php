<?php
/* =========================================
   WORKVERRA SOLUTIONS — CONTACT FORM HANDLER
   submit_contact.php
   ========================================= */

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

require_once 'db.php';

// Sanitize inputs
function clean($val) {
    return htmlspecialchars(strip_tags(trim($val)));
}

$name         = clean($_POST['name'] ?? '');
$email        = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$phone        = clean($_POST['phone'] ?? '');
$project_type = clean($_POST['project_type'] ?? '');
$message      = clean($_POST['message'] ?? '');

// Validate
$errors = [];
if (empty($name))    $errors[] = 'Name is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
if (empty($message)) $errors[] = 'Message is required.';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// Insert into DB
$db = getDB();
$stmt = $db->prepare(
    "INSERT INTO contact_requests (name, email, phone, project_type, message) VALUES (?, ?, ?, ?, ?)"
);

if ($stmt) {
    $stmt->bind_param('sssss', $name, $email, $phone, $project_type, $message);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Message sent successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Prepare statement failed.']);
}

$db->close();
?>
