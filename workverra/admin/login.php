<?php
/* =========================================
   WORKVERRA — ADMIN LOGIN
   admin/login.php
   ========================================= */
session_start();

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../db.php';

    $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter email and password.';
    } else {
        $db   = getDB();
        $stmt = $db->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id']        = $user['id'];
                $_SESSION['admin_name']      = $user['name'];
                $_SESSION['admin_email']     = $user['email'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid email or password.';
            }
        } else {
            $error = 'Invalid email or password.';
        }
        $stmt->close();
        $db->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login — WorkVerra Solutions</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Exo+2:wght@300;400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../style.css" />
  <style>
    body { display: flex; align-items: center; justify-content: center; min-height: 100vh; cursor: default; }
    .login-card {
      width: 100%; max-width: 420px; padding: 48px 40px;
      background: var(--bg-card); border: 1px solid var(--border-glow);
      border-radius: 16px; backdrop-filter: blur(20px);
      box-shadow: 0 0 60px rgba(0,198,255,0.08);
    }
    .login-logo {
      font-family: var(--font-display); text-align: center; margin-bottom: 32px;
    }
    .login-logo .logo-letter {
      font-size: 3.5rem; font-weight: 900;
      background: linear-gradient(135deg, var(--neon-blue), var(--neon-orange));
      -webkit-background-clip: text; -webkit-text-fill-color: transparent;
      display: block;
    }
    .login-logo .logo-sub { font-size: 0.6rem; letter-spacing: 4px; color: var(--text-muted); text-transform: uppercase; }
    .login-title { font-family: var(--font-display); font-size: 1.2rem; text-align: center; margin-bottom: 8px; }
    .login-sub { text-align: center; color: var(--text-muted); font-size: 0.85rem; margin-bottom: 28px; }
    .error-alert {
      background: rgba(255,50,50,0.1); border: 1px solid rgba(255,50,50,0.3);
      color: #ff7070; border-radius: 6px; padding: 12px 16px;
      font-size: 0.88rem; margin-bottom: 20px; text-align: center;
    }
    label { font-family: var(--font-display); font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase; color: var(--text-muted); display: block; margin-bottom: 8px; }
    .back-link { display: block; text-align: center; margin-top: 24px; color: var(--text-muted); font-size: 0.85rem; text-decoration: none; }
    .back-link:hover { color: var(--neon-blue); }
    #cursor, #cursor-trail { display: none; }
    .bg-dots {
      position: fixed; inset: 0; z-index: -1;
      background-image: radial-gradient(rgba(0,198,255,0.06) 1px, transparent 1px);
      background-size: 28px 28px;
    }
  </style>
</head>
<body>
  <div class="bg-dots"></div>
  <div class="login-card">
    <div class="login-logo">
      <span class="logo-letter">W</span>
      <span class="logo-sub">WorkVerra Admin</span>
    </div>
    <h2 class="login-title">Admin <span class="glow-text">Login</span></h2>
    <p class="login-sub">Authorized personnel only</p>
    
    <?php if ($error): ?>
      <div class="error-alert"><i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="mb-4">
        <label for="email">Email Address</label>
        <div class="form-group-glow">
          <input type="email" id="email" name="email" class="form-control-glow"
            placeholder="admin@workverra.com" required
            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
        </div>
      </div>
      <div class="mb-4">
        <label for="password">Password</label>
        <div class="form-group-glow" style="position:relative">
          <input type="password" id="password" name="password" class="form-control-glow"
            placeholder="••••••••••" required />
          <button type="button" id="togglePwd"
            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;">
            <i class="fas fa-eye" id="pwdIcon"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn-primary-glow w-100 ripple" style="justify-content:center;">
        <i class="fas fa-sign-in-alt me-2"></i>Login to Dashboard
      </button>
    </form>
    <a href="../index.php" class="back-link"><i class="fas fa-arrow-left me-2"></i>Back to Website</a>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    // Password toggle
    $('#togglePwd').on('click', function() {
      const pwd = $('#password');
      const icon = $('#pwdIcon');
      if (pwd.attr('type') === 'password') {
        pwd.attr('type', 'text');
        icon.removeClass('fa-eye').addClass('fa-eye-slash');
      } else {
        pwd.attr('type', 'password');
        icon.removeClass('fa-eye-slash').addClass('fa-eye');
      }
    });
    // Ripple
    $(document).on('click', '.ripple', function(e) {
      const btn = $(this), circle = $('<span class="ripple-circle"></span>');
      const d = Math.max(btn.outerWidth(), btn.outerHeight());
      circle.css({ width: d, height: d, left: e.pageX - btn.offset().left - d/2, top: e.pageY - btn.offset().top - d/2 });
      btn.append(circle);
      setTimeout(() => circle.remove(), 700);
    });
  </script>
</body>
</html>
