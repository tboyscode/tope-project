<?php
session_start();

// Redirect if already logged in
/*if (isset($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'teacher':
            header("Location: ../teacher/dashboard.php");
            exit();
        case 'admin':
            header("Location: ../admin/dashboard.php");
            exit();
        case 'student':
            header("Location: ../student/dashboard.php");
            exit();
    }
}*/

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - TOPE Portal</title>
</head>
<body>
    <h2>Login</h2>

    <form action="login_process.php" method="POST">
        <label>Email or Username:</label><br>
        <input type="text" name="email_username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

       <!-- <label>Role:</label><br>
        <select name="role" onchange="toggleFields()" required>
            <option value="">Select...</option>
            <option value="admin">Admin</option>
            <option value="teacher">Teacher</option>
            <option value="student">Student</option>
        </select><br>--><br>
         <script>
        function toggleFields() {
            const role = document.getElementById("role").value;
            const classGroup = document.getElementById("class-group");
            const deptGroup = document.getElementById("department-group");
            const classSelect = document.getElementById("class");

            if (role === "student") {
                classGroup.style.display = "block";

                // Trigger class check
                checkClass();
            } else {
                classGroup.style.display = "none";
                deptGroup.style.display = "none";
            }
        }

        function checkClass() {
            const classValue = document.getElementById("class").value;
            const deptGroup = document.getElementById("department-group");

            if (classValue === "SS1" || classValue === "SS2" || classValue === "SS3") {
                deptGroup.style.display = "block";
            } else {
                deptGroup.style.display = "none";
            }
        }
    </script>
<div class="container">

    <?php if (!empty($error)) : ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

        <label>Role</label>
        <select name="role" id="role" onchange="toggleFields()" required>
            <option value="">Select Role</option>
            <option value="superadmin">Admin</option>
            <option value="teacher">Teacher</option>
            <option value="student">Student</option>
        </select>

        <div id="class-group" style="display: none;">
            <label>Class</label>
            <select name="class" id="class" onchange="checkClass()">
                <option value="">Select Class</option>
                <option value="JSS1">JSS1</option>
                <option value="JSS2">JSS2</option>
                <option value="JSS3">JSS3</option>
                <option value="SS1">SS1</option>
                <option value="SS2">SS2</option>
                <option value="SS3">SS3</option>
            </select>
        </div>
</div>

<script>
    // Hide/Show Email or Username fields depending on role
    document.getElementById("role").addEventListener("change", function () {
        const role = this.value;
        const emailGroup = document.getElementById("email-group");
        const usernameGroup = document.getElementById("username-group");

        if (role === "teacher") {
            emailGroup.style.display = "block";
            usernameGroup.style.display = "none";
        } else if (role === "student") {
            emailGroup.style.display = "none";
            usernameGroup.style.display = "block";
        } else {
            emailGroup.style.display = "none";
            usernameGroup.style.display = "none";
        }
    });
</script>


        <button type="submit">Login</button>
    </form>
</body>
</html>
