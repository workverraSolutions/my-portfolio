// =========================
// public/contact.php
// =========================
<?php require_once '../core/csrf.php'; ?>
<form method="POST" action="../controllers/ContactController.php">
    <input type="hidden" name="csrf_token" value="<?= generateToken(); ?>">
    <input type="text" name="name" required>
    <input type="email" name="email" required>
    <textarea name="message"></textarea>
    <button type="submit">Send</button>
</form>
