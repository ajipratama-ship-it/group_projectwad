<?php
session_start();
include 'db_config.php'; // Connection to myssip database

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 1. Search for the user by email
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // 2. Verify the hashed password
        if (password_verify($password, $user['password'])) {
            // Success! Store user info in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            
            // Redirect to the home page
            header("Location: home.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | President University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0 login-container">
        
        <div class="col-lg-6 login-sidebar d-flex flex-column justify-content-center">
            <h1 class="fw-bold text-white display-4 px-5">Login Page</h1>
            <p class="text-white-50 px-5">Please login to your account to continue to the webstie portal.</p>
        </div>

        <div class="col-lg-6 login-form-section">
            <div class="content-wrapper">
                <img src="presuniv.png" alt="President University Logo" class="university-logo-top">

                <div class="form-box">
                    <h2 class="fw-bold mb-1" style="color: #003A63;">Login</h2>
                    <p class="text-muted small mb-4">Enter your email and password</p>

                    <?php if($error): ?>
                        <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form action="login.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="name@email.com" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-login shadow-sm">Login</button>
                        </div>

                        <div class="text-center small">
                            <span class="text-muted">Don't have an account?</span> 
                            <a href="register.php" class="register-link">Register now</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>