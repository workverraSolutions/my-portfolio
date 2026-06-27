// =========================
// models/Contact.php
// =========================
<?php
require_once __DIR__ . '/../config/db.php';

class Contact {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function save($name, $email, $message) {
        $stmt = $this->pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $email, $message]);
    }

    public function all() {
        return $this->pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
    }
}
?>