<?php
session_start();
// Cek jika user belum login, lempar kembali ke login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db_config.php';

// Ambil data semua member dari database
$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Portal | President University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top shadow">
    <div class="container">
        <div class="ms-auto">
            <a href="logout.php" class="btn btn-logout-custom px-4 fw-bold">Logout</a>
        </div>
    </div>
</nav>

<header class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-800 mb-2">Group Website</h1>
        <p class="text-muted lead">Discover and connect with our talented members.</p>
    </div>
</header>

<div class="container mb-5">
    <div class="row justify-content-center g-4">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col-6 col-md-4 col-lg-3 d-flex justify-content-center">
                    <div class="member-card">
                        <div class="profile-frame">
                            <img src="uploads/<?php echo htmlspecialchars($row['profile_photo']); ?>" alt="Profile">
                        </div>
                        <div class="card-body px-0">
                            <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($row['full_name']); ?></h6>
                            <p class="small text-muted mb-3">Batch <?php echo htmlspecialchars($row['batch']); ?></p>
                            <button class="btn btn-view-profile" data-bs-toggle="modal" data-bs-target="#modal<?php echo $row['id']; ?>">
                                View Profile
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modal<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg">
                            <div class="modal-body p-5 text-center">
                                <button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="Close"></button>
                                <div class="modal-photo-wrapper mx-auto mb-4">
                                    <img src="uploads/<?php echo $row['profile_photo']; ?>" class="rounded-circle shadow" width="120" height="120" style="object-fit: cover;">
                                </div>
                                <h3 class="fw-800 mb-1"><?php echo htmlspecialchars($row['full_name']); ?></h3>
                                <p>NIM: <?php echo htmlspecialchars($row['nim_student_id']); ?></p>
                                
                                <div class="text-start p-4 bg-light rounded-4">
                                    <label class="small text-muted text-uppercase fw-bold letter-spacing-1">Background</label>
                                    <p class="mb-0 mt-1"><?php echo nl2br(htmlspecialchars($row['background_description'])); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-muted">Belum ada anggota yang terdaftar.</p>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>