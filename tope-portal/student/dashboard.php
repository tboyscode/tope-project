<?php
session_start();
require_once("../config.php");

// Check if logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/student_login.php");
    exit;
}

$student_id = $_SESSION['student_id'];
$student_class = $_SESSION['class'];  // assuming you stored it during login
$student_term = $_SESSION['term'] ?? 'First Term'; // optional

// Fetch subjects for the student's class
$stmt = $pdo->prepare("SELECT * FROM subjects WHERE class = :class");
$stmt->execute(['class' => $student_class]);
$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f6fa;
            font-family: "Poppins", sans-serif;
        }
        .tile {
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s ease-in-out;
        }
        .tile:hover {
            transform: scale(1.05);
            background: #f0f9ff;
        }
        .logout-btn {
            position: absolute;
            top: 20px;
            right: 30px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <a href="../auth/logout.php" class="btn btn-danger logout-btn">Logout</a>
    <h2 class="mb-4 text-center">Welcome to your Dashboard</h2>
    <h5 class="text-center mb-5">Class: <?= htmlspecialchars($student_class) ?> | Term: <?= htmlspecialchars($student_term) ?></h5>

    <div class="row g-4">
        <?php if ($subjects): ?>
            <?php foreach ($subjects as $subject): ?>
                <div class="col-md-3">
                    <a href="subjects.php?subject_id=<?= $subject['id'] ?>" class="text-decoration-none text-dark">
                        <div class="tile">
                            <h5><?= htmlspecialchars($subject['subject_name']) ?></h5>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center">No subjects found for your class.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
