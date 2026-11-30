<?php
require_once __DIR__ . '/../includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $error = 'Completa todos los campos.';
    } else {
        try {
            $stmt = getDB()->prepare('SELECT * FROM usuarios WHERE username = ?');
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_user'] = $user['username'];
                header('Location: index.php');
                exit;
            } else {
                $error = 'Usuario o contraseña incorrectos.';
            }
        } catch (PDOException $e) {
            $error = 'Error de conexión a la base de datos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<script>
(function () {
  document.documentElement.classList.add('js');
  var theme = 'light';
  try {
    var saved = localStorage.getItem('bardial-theme');
    if (saved === 'dark' || saved === 'light') {
      theme = saved;
    } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
      theme = 'dark';
    }
  } catch (e) {}
  document.documentElement.setAttribute('data-theme', theme);
})();
</script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Iniciar Sesión — Bardial Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../assets/css/tokens.css">
<link rel="stylesheet" href="../assets/css/base.css">
<link rel="stylesheet" href="../assets/css/admin.css">
<style>
body.admin-login {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--color-cream);
  padding: 1.5rem;
  position: relative;
}
body.admin-login::before {
  content: '';
  position: absolute;
  inset: 0;
  background: radial-gradient(ellipse at 50% 0%, rgba(176,138,71,.08) 0%, transparent 55%);
  pointer-events: none;
}
.login-wrap { width: 100%; max-width: 440px; position: relative; }
.login-card {
  background: var(--admin-surface);
  border: 1px solid var(--admin-border);
  border-radius: 20px;
  box-shadow: var(--admin-shadow);
  padding: 2.5rem 2rem;
}
.login-brand { display: inline-flex; justify-content: center; text-decoration: none; }
.login-brand img { height: 44px; width: auto; display: block; }
.login-brand .logo-dark { display: none; }
:root[data-theme="dark"] .login-brand .logo-light { display: none; }
:root[data-theme="dark"] .login-brand .logo-dark { display: block; }
.login-sub {
  color: var(--admin-muted);
  font-size: .72rem;
  font-weight: 600;
  letter-spacing: 2px;
  text-transform: uppercase;
  margin-top: .85rem;
  margin-bottom: 0;
}
.login-card .form-label {
  font-size: .76rem;
  font-weight: 600;
  color: var(--admin-muted);
}
.login-card .input-group-text {
  border-radius: var(--admin-radius-sm) 0 0 var(--admin-radius-sm);
  border: 1.5px solid var(--admin-border);
  background: var(--admin-surface-alt);
  color: var(--admin-muted);
}
.login-card .form-control {
  border-radius: 0 var(--admin-radius-sm) var(--admin-radius-sm) 0;
  border: 1.5px solid var(--admin-border);
  border-left: 0;
  padding: .72rem 1rem;
  background: var(--admin-surface);
  color: var(--admin-text);
}
.login-card .form-control:focus {
  border-color: var(--color-gold);
  box-shadow: 0 0 0 3px rgba(176,138,71,.15);
}
.login-card .input-group:focus-within .input-group-text {
  border-color: var(--color-gold);
  color: var(--color-gold);
}
.btn-login {
  background: linear-gradient(135deg, var(--color-gold) 0%, var(--color-gold-dark) 100%);
  color: #091d30;
  font-weight: 600;
  border: none;
  border-radius: var(--admin-radius-sm);
  padding: .78rem 1rem;
  font-size: .9rem;
  transition: var(--admin-transition);
}
.btn-login:hover {
  transform: translateY(-1px);
  box-shadow: 0 8px 24px rgba(176,138,71,.28);
  color: #091d30;
}
.login-theme-toggle {
  position: absolute;
  top: 1rem;
  right: 1rem;
}
</style>
</head>
<body class="admin-login">
<button type="button" class="theme-toggle login-theme-toggle" id="adminThemeToggle" aria-label="Cambiar tema">
  <i class="bi bi-moon-stars icon-moon"></i>
  <i class="bi bi-sun icon-sun"></i>
</button>
<div class="login-wrap">
<div class="login-card">
<div class="text-center mb-4">
<a href="../index.php" class="login-brand" aria-label="Bardial">
  <img src="../assets/images/logo.png" alt="Bardial" class="logo-light">
  <img src="../assets/images/logo-curvas-01.png" alt="Bardial" class="logo-dark">
</a>
<p class="login-sub">Panel de Administración</p>
</div>

<?php if ($error): ?>
<div class="alert alert-danger py-2 small border-0 rounded-3 mb-3" style="background:rgba(220,38,38,.1);color:#dc2626;">
<i class="bi bi-exclamation-circle me-1"></i> <?php echo htmlspecialchars($error); ?>
</div>
<?php endif; ?>

<form method="post">
<div class="mb-3">
<label class="form-label" for="username">Usuario</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-person"></i></span>
<input class="form-control" id="username" name="username" type="text" required autocomplete="username" placeholder="admin">
</div>
</div>
<div class="mb-4">
<label class="form-label" for="password">Contraseña</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-lock"></i></span>
<input class="form-control" id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••">
</div>
</div>
<button class="btn btn-login w-100" type="submit">
<i class="bi bi-arrow-right-circle me-2"></i> Entrar
</button>
</form>

<div class="text-center mt-4">
<a class="small text-decoration-none" style="color:var(--admin-muted);" href="../index.php">
<i class="bi bi-arrow-left me-1"></i> Volver al sitio
</a>
</div>
</div>
</div>
<script>
(function () {
  var btn = document.getElementById('adminThemeToggle');
  if (!btn) return;
  btn.addEventListener('click', function () {
    var current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    var next = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    try { localStorage.setItem('bardial-theme', next); } catch (e) {}
  });
})();
</script>
</body>
</html>
