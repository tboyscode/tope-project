<?php
session_start();
require_once("../config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_username = trim($_POST['email_username']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);
    $class = trim($_POST['class']);

    if (!empty($email_username) && !empty($password) && !empty($role)) {
        // Fetch user by email or username and role
        $stmt = $pdo->prepare("SELECT * FROM users WHERE (email = :email OR username = :username) AND role = :role LIMIT 1");
        $stmt->execute([
            ':email' => $email_username,
            ':username' => $email_username,
            ':role' => $role
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify user exists and password matches
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];

            if ($user['role'] === 'student') {
                $_SESSION['class'] = $user['class'];
            }

            // Redirect based on role
            if ($user['role'] === 'superadmin') {
                header("Location: ../admin/dashboard.php");
            } elseif ($user['role'] === 'teacher') {
                header("Location: ../teacher/dashboard.php");
            } elseif ($user['role'] === 'student') {
                header("Location: ../student/dashboard.php");
            }
            exit();
        } else {
            echo "<script>alert('Invalid credentials!'); window.location='login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Please fill all fields!'); window.location='login.php';</script>";
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
