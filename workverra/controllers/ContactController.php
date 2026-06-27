// =========================
// controllers/ContactController.php
// =========================
<?php
require_once __DIR__ . '/../models/Contact.php';
require_once __DIR__ . '/../core/csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyToken($_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    $name = htmlspecialchars($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars($_POST['message']);

    $contact = new Contact($pdo);
    $contact->save($name, $email, $message);

    echo "Success";
}
?>
