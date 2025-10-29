<?php
// auth/register_student.php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   // if (!verify_csrf($_POST['_csrf'] ?? '')) { flash_set('error','Invalid CSRF'); header('Location: register_student.php'); exit; }

    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $class = $_POST['class'] ?? '';
    $department = $_POST['department'] ?: null;

    if ($password !== $confirm) { flash_set('error','Passwords do not match'); header('Location: register_student.php'); exit; }
    if (empty($name) || empty($username) || empty($password) || empty($class)) { flash_set('error','Fill all required fields'); header('Location: register_student.php'); exit; }

    // unique username
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username LIMIT 1');
    $stmt->execute(['username'=>$username]);
    if ($stmt->fetch()) { flash_set('error','Username already taken'); header('Location: register_student.php'); exit; }

    $pwHash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $pdo->prepare('INSERT INTO users (name,username,password,role,class,department,is_active) VALUES (:name,:username,:pw,"student",:class,:dept,1)');
    $insert->execute(['name'=>$name,'username'=>$username,'pw'=>$pwHash,'class'=>$class,'dept'=>$department]);

   // flash_set('success','Student registered. You can login.');
    header('Location: login.php'); exit;
}

$token = csrf_token();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Register Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="p-4"><div class="container">
  <h2>Register (Student)</h2>
  <?php if ($m=flash_get('error')): ?><div class="alert alert-danger"><?=htmlspecialchars($m)?></div><?php endif; ?>
  <?php if ($m=flash_get('success')): ?><div class="alert alert-success"><?=htmlspecialchars($m)?></div><?php endif; ?>
  <form method="POST">
    <input type="hidden" name="_csrf" value="<?=htmlspecialchars($token)?>">
    <div class="mb-3"><label>Name</label><input name="name" class="form-control" required></div>
    <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
    <div class="mb-3"><label>Password</label><input name="password" type="password" class="form-control" required></div>
    <div class="mb-3"><label>Confirm Password</label><input name="confirm_password" type="password" class="form-control" required></div>
    <div class="mb-3"><label>Class</label>
      <select name="class" class="form-control" required>
        <option value="JS1">JS1</option><option value="JS2">JS2</option><option value="JS3">JS3</option>
        <option value="SS1">SS1</option><option value="SS2">SS2</option><option value="SS3">SS3</option>
      </select>
    </div>
    <div class="mb-3"><label>Department (required for SS1-SS3)</label>
      <select name="department" class="form-control">
        <option value="">--</option><option value="Science">Science</option><option value="Art">Art</option><option value="Commercial">Commercial</option>
      </select>
    </div>
   <!-- <button type="submit" class="btn btn-primary">Register</button> -->
    <input type="submit" value="Register">
  </form>
  <hr><a href="login.php">Login</a>
</div></body></html>
