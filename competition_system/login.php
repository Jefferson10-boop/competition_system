<?php
session_start();
include('includes/db.php');
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$_POST['username']]);
    $user = $stmt->fetch();
    
    if ($user && $_POST['password'] == $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: admin/dashboard.php");
        exit();
    } else { 
        $error = "Invalid username or password!"; 
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - CompeteTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background: url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1350&q=80') no-repeat center center fixed; background-size: cover; }
        .background-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); z-index: 1; }
        .container { position: relative; z-index: 2; }
        .login-card { background: rgba(255, 255, 255, 0.98); border-radius: 15px; max-width: 500px; width: 100%; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.5); }
        .logo-circle { width: 50px; height: 50px; background: #0d6efd; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; margin: 0 auto 15px; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">
<div class="background-overlay"></div>
<div class="container">
    <div class="login-card mx-auto">
        <div class="text-center mb-4">
            <div class="logo-circle"><i class="fas fa-trophy"></i></div>
            <h4 class="fw-bold m-0">CompeteTrack Login</h4>
            <p class="text-muted small">Sign in to manage competitions</p>
        </div>

        <?php if($error): ?> <div class="alert alert-danger py-2 small text-center"><?= $error ?></div> <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted small"></i></span>
                    <input type="text" name="username" class="form-control border-start-0" placeholder="Enter username" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted small"></i></span>
                    <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0" placeholder="••••••••" required>
                    <button class="btn btn-light border border-start-0 text-muted" type="button" id="toggleBtn">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check"><input type="checkbox" class="form-check-input" id="rem"><label class="form-check-label small" for="rem">Remember</label></div>
                <a href="forgot_password.php" class="small text-decoration-none text-primary">Forgot Password?</a>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm mb-3">Login</button>
            
            <div class="text-center">
                <p class="small text-muted">Don't have an account? <a href="signup.php" class="text-primary fw-bold text-decoration-none">Sign Up</a></p>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('toggleBtn').addEventListener('click', function () {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        eyeIcon.classList.toggle('fa-eye');
        eyeIcon.classList.toggle('fa-eye-slash');
    });
</script>
</body>
</html>