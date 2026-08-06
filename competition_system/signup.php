<?php
include('includes/db.php');
$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = 'admin'; 

    // 1. Check if username OR email already exists
    $check = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $check->execute([$username, $email]);
    
    if ($check->fetch()) {
        $error = "Username or Email is already registered!";
    } else {
        // 2. Insert new user with Email
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$username, $email, $password, $role])) {
            $message = "Account created successfully! <a href='login.php' class='fw-bold text-decoration-none'>Login here</a>";
        } else {
            $error = "Something went wrong. Try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - CompeteTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background: url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1350&q=80') no-repeat center center fixed; background-size: cover; }
        .background-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); z-index: 1; }
        .container { position: relative; z-index: 2; }
        .login-card { background: rgba(255, 255, 255, 0.98); border-radius: 15px; max-width: 500px; width: 100%; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.5); }
        .logo-circle { width: 50px; height: 50px; background: #198754; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; margin: 0 auto 15px; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">

<div class="background-overlay"></div>

<div class="container">
    <div class="login-card mx-auto">
        <div class="text-center mb-4">
            <div class="logo-circle"><i class="fas fa-user-plus"></i></div>
            <h4 class="fw-bold m-0">Create Account</h4>
            <p class="text-muted small">Join the Competition Management System</p>
        </div>

        <?php if($error): ?> <div class="alert alert-danger py-2 small text-center"><?= $error ?></div> <?php endif; ?>
        <?php if($message): ?> <div class="alert alert-success py-2 small text-center"><?= $message ?></div> <?php endif; ?>

        <form method="POST">
            <!-- Username Field -->
            <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted small"><i class="fas fa-user"></i></span>
                    <input type="text" name="username" class="form-control border-start-0" placeholder="e.g. admin_josh" required>
                </div>
            </div>

            <!-- Email Field (NEW) -->
            <div class="mb-3">
                <label class="form-label small fw-bold">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted small"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control border-start-0" placeholder="e.g. josh@example.com" required>
                </div>
            </div>

            <!-- Password Field -->
            <div class="mb-4">
                <label class="form-label small fw-bold">Create Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted small"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" id="passInput" class="form-control border-start-0 border-end-0" placeholder="••••••••" required>
                    <button class="btn btn-light border border-start-0 text-muted" type="button" id="eyeBtn">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100 fw-bold py-2 shadow-sm mb-3">Register Now</button>
            
            <div class="text-center border-top pt-3">
                <p class="small text-muted">Already have an account? <a href="login.php" class="text-primary fw-bold text-decoration-none">Login</a></p>
            </div>
        </form>
    </div>
</div>

<script>
    // Toggle Password Visibility
    document.getElementById('eyeBtn').addEventListener('click', function () {
        const pInput = document.getElementById('passInput');
        const eIcon = document.getElementById('eyeIcon');
        const isPassword = pInput.getAttribute('type') === 'password';
        
        pInput.setAttribute('type', isPassword ? 'text' : 'password');
        eIcon.classList.toggle('fa-eye');
        eIcon.classList.toggle('fa-eye-slash');
    });
</script>

</body>
</html>