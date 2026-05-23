<?php
// register.php - New user registration
// This file is a convenience helper to create test accounts.
require_once 'session.php';
require_once 'db.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username        = trim($_POST['username']         ?? '');
    $password        = $_POST['password']              ?? '';
    $passwordConfirm = $_POST['password_confirm']      ?? '';

    // Validation
    if (empty($username) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (strlen($username) < 3 || strlen($username) > 100) {
        $error = 'Username must be between 3 and 100 characters.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username may only contain letters, numbers, and underscores.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $passwordConfirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check if username already taken
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'That username is already taken. Please choose another.';
        } else {
            // Hash password and insert
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt   = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hashed]);
            $success = 'Account created! You can now log in.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – BookVault</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0f0e0c; --card: #1a1915; --border: #2e2c27;
            --gold: #c9a84c; --gold-dim: #7a6430;
            --text: #e8e3d8; --muted: #7a776e;
            --danger-bg: #1e0e0d; --success-bg: #0d1e14;
        }
        body {
            min-height: 100vh;
            background-color: var(--bg);
            background-image: radial-gradient(ellipse 60% 50% at 50% -10%, rgba(201,168,76,0.12) 0%, transparent 70%);
            display: flex; align-items: center; justify-content: center;
            font-family: 'DM Sans', sans-serif; color: var(--text); padding: 2rem;
        }
        .wrapper { width: 100%; max-width: 420px; animation: fadeUp 0.6s ease both; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:translateY(0); } }
        .logo { text-align:center; margin-bottom:2.5rem; }
        .logo-icon { display:inline-flex; align-items:center; justify-content:center; width:56px; height:56px; border-radius:14px; background:linear-gradient(135deg,var(--gold-dim),var(--gold)); font-size:1.6rem; margin-bottom:1rem; box-shadow:0 0 30px rgba(201,168,76,0.25); }
        .logo h1 { font-family:'Playfair Display',serif; font-size:1.6rem; }
        .logo p { font-size:0.82rem; color:var(--muted); margin-top:0.3rem; letter-spacing:0.08em; text-transform:uppercase; }
        .card { background:var(--card); border:1px solid var(--border); border-radius:18px; padding:2.5rem 2rem; box-shadow:0 4px 40px rgba(0,0,0,0.5); }
        .card h2 { font-family:'Playfair Display',serif; font-size:1.4rem; margin-bottom:0.4rem; }
        .card .subtitle { font-size:0.85rem; color:var(--muted); margin-bottom:2rem; }
        .alert { padding:0.85rem 1rem; border-radius:10px; font-size:0.88rem; margin-bottom:1.5rem; }
        .alert-error   { background:var(--danger-bg);  border:1px solid rgba(192,57,43,0.4);  color:#e88; }
        .alert-success { background:var(--success-bg); border:1px solid rgba(39,174,96,0.3);  color:#6ddd95; }
        .form-group { margin-bottom:1.25rem; }
        label { display:block; font-size:0.82rem; font-weight:500; color:var(--muted); margin-bottom:0.5rem; letter-spacing:0.05em; text-transform:uppercase; }
        input { width:100%; padding:0.8rem 1rem; background:var(--bg); border:1px solid var(--border); border-radius:10px; color:var(--text); font-family:'DM Sans',sans-serif; font-size:0.95rem; outline:none; transition:border-color 0.2s,box-shadow 0.2s; }
        input:focus { border-color:var(--gold-dim); box-shadow:0 0 0 3px rgba(201,168,76,0.12); }
        input::placeholder { color:var(--muted); opacity:0.6; }
        .btn { display:block; width:100%; padding:0.9rem; background:linear-gradient(135deg,var(--gold-dim),var(--gold)); color:#0f0e0c; border:none; border-radius:10px; font-family:'DM Sans',sans-serif; font-size:0.95rem; font-weight:600; cursor:pointer; transition:opacity 0.2s,transform 0.15s; margin-top:1.5rem; }
        .btn:hover { opacity:0.9; transform:translateY(-1px); }
        hr { border:none; border-top:1px solid var(--border); margin:1.5rem 0; }
        .login-hint { text-align:center; font-size:0.85rem; color:var(--muted); }
        .login-hint a { color:var(--gold); text-decoration:none; font-weight:500; }
        .login-hint a:hover { text-decoration:underline; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="logo">
        <div class="logo-icon">📚</div>
        <h1>BookVault</h1>
        <p>Library Management System</p>
    </div>
    <div class="card">
        <h2>Create account</h2>
        <p class="subtitle">Join the library system</p>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success">✓ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Choose a username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="At least 6 characters">
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirm" placeholder="Repeat your password">
            </div>
            <button type="submit" class="btn">Create Account →</button>
        </form>

        <hr>
        <div class="login-hint">Already have an account? <a href="login.php">Sign in</a></div>
    </div>
</div>
</body>
</html>
