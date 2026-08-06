
<?php
include('includes/db.php');
$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];

    // Check if user exists in database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?"); // Assuming username is the email
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // In a real app, you'd send an email here. For the project, we show a success message.
        $message = "A reset link has been sent to your email address.";
    } else {
        $error = "No account found with that email address.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password - CompeteTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1350&q=80') no-repeat center center fixed;
            background-size: cover;
        }
        .background-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); z-index: 1; }
        .container { position: relative; z-index: 2; }
        .login-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 15px;
            max-width: 500px;
            width: 100%;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
        }
        .logo-circle { width: 50px; height: 50px; background: #6c757d; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; margin: 0 auto 15px; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">

<div class="background-overlay"></div>

<div class="container">
    <div class="login-card mx-auto">
        <div class="text-center mb-4">
            <div class="logo-circle"><i class="fas fa-key"></i></div>
            <h4 class="fw-bold m-0">Reset Password</h4>
            <p class="text-muted small">Enter your email to receive a reset link</p>
        </div>

        <?php if($message): ?> 
            <div class="alert alert-success py-2 small text-center"><?= $message ?></div> 
        <?php endif; ?>

        <?php if($error): ?> 
            <div class="alert alert-danger py-2 small text-center"><?= $error ?></div> 
        <?php endif; ?>

        <form method="POST">
            <div class="mb-4">
                <label class="form-label small fw-bold">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted small"></i></span>
                    <input type="email" name="email" class="form-control border-start-0" placeholder="name@example.com" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm mb-3">
                Send Reset Link <i class="fas fa-paper-plane ms-2"></i>
            </button>

            <div class="text-center">
                <a href="login.php" class="small text-decoration-none text-muted">
                    <i class="fas fa-arrow-left me-1"></i> Back to Login
                </a>
            </div>
        </form>
    </div>
</div>

</body>
</html>