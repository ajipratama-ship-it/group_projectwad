<?php
include 'db_config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $nim      = $_POST['nim'];
    $batch    = $_POST['batch'];
    $desc     = $_POST['description'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encrypting password
    
    // Handle File Upload
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir); // Create folder if it doesn't exist
    
    $file_name = time() . "_" . basename($_FILES["profile_img"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["profile_img"]["tmp_name"], $target_file)) {
        // Insert into Database
        $sql = "INSERT INTO users (full_name, nim_student_id, batch, background_description, email, password, profile_photo) 
                VALUES ('$fullname', '$nim', '$batch', '$desc', '$email', '$password', '$file_name')";

        if ($conn->query($sql) === TRUE) {
            $message = "<div class='alert alert-success'>Registration successful! <a href='login.php'>Login here</a></div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Failed to upload image.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account | President University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0 login-container">
        
        <div class="col-lg-6 login-sidebar d-flex flex-column justify-content-center align-items-center text-center">
            <div class="branding-content">
                <img src="presuniv.png" alt="President University Logo" class="pu-sidebar-logo mb-3">
                <h1 class="fw-bold text-white">Create Account</h1>
                <p class="text-white-50 px-4 small">Complete your profile to join our class and access student campus data</p>
            </div>
        </div>

        <div class="col-lg-6 login-form-section">
            <div class="form-wrapper">
                <h3 class="fw-bold mb-3" style="color: #003A63;">Register</h3>
                
                <?php echo $message; ?>

                <form action="register.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3 d-flex align-items-center">
                        <label for="profile_img" class="upload-box d-flex align-items-center justify-content-center">
                            <i class="bi bi-plus-lg"></i>
                        </label>
                        <span class="ms-3 small text-muted fw-bold">Upload profile photo</span>
                        <input type="file" id="profile_img" name="profile_img" hidden required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold">Full Name</label>
                        <input type="text" name="fullname" class="form-control" placeholder="Enter full name" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold">NIM / Student ID</label>
                        <input type="text" name="nim" class="form-control" placeholder="001202300001" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold">Batch</label>
                        <input type="text" name="batch" class="form-control" placeholder="2025" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold">Background Description</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Tell us about yourself..."></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="name@email.com" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>

                    <div class="row g-2">
                        <div class="col-4">
                            <a href="login.php" class="btn btn-back w-100">Back</a>
                        </div>
                        <div class="col-8">
                            <button type="submit" class="btn btn-login w-100">Register Now</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

</body>
</html>