<?php
require_once("../config.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subjectName = trim($_POST['subject_name']);

    if (!empty($subjectName)) {
        // Convert subject name to lowercase for consistency
        $normalizedName = strtolower($subjectName);

        // Check for duplicate subject (case-insensitive)
        $check = $pdo->prepare("SELECT * FROM subjects WHERE LOWER(TRIM(subject_name)) = :subject_name");
        $check->execute([':subject_name' => $normalizedName]);

        if ($check->rowCount() > 0) {
            $message = "<p style='color:red;'>⚠️ Subject already exists!</p>";
        } else {
            // Insert new subject
            $stmt = $pdo->prepare("INSERT INTO subjects (subject_name) VALUES (:subject_name)");
            $stmt->execute([':subject_name' => ucwords($subjectName)]);
            $message = "<p style='color:green;'>✅ Subject created successfully!</p>";
        }
    } else {
        $message = "<p style='color:red;'>❌ Please enter a subject name.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Subject</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 30px;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            width: 320px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover {
            background: #0056b3;
        }
        p {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2>Admin: Create New Subject</h2>
    <?= $message ?>
    <form method="POST">
        <label>Subject Name:</label>
        <input type="text" name="subject_name" placeholder="Enter subject name..." required>
        <button type="submit">Create Subject</button>
    </form>
</body>
</html>
