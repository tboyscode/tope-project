<?php
require_once '../config.php';
//require_role('superadmin');

$pending = $pdo->query("SELECT * FROM users WHERE role='teacher' AND is_active=0")->fetchAll();
$teachers = $pdo->query("SELECT * FROM users WHERE role='teacher'")->fetchAll();
$students = $pdo->query("SELECT * FROM users WHERE role='student'")->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="p-4"><div class="container">
  <h2>Admin Dashboard</h2><a href="../auth/logout.php" class="btn btn-sm btn-secondary">Logout</a><hr>

  <h4>Pending Teachers</h4>
  <?php if(empty($pending)): ?><p>No pending teachers.</p><?php else: ?>
    <table class="table"><thead><tr><th>Name</th><th>Email</th><th>Action</th></tr></thead><tbody>
    <?php foreach($pending as $p): ?>
      <tr>
        <td><?=htmlspecialchars($p['name'])?></td>
        <td><?=htmlspecialchars($p['email'])?></td>
        <td>
          <a href="approve.php?id=<?=$p['id']?>" class="btn btn-sm btn-success">Approve</a>
          <a href="delete.php?id=<?=$p['id']?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody></table>
  <?php endif; 
  ?>

  <h4 class="mt-4">Teachers (Total: <?=count($teachers)?>)</h4>
  <h4 class="mt-2">Students (Total: <?=count($students)?>)</h4>
</div>
</body></html>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <title>CRUD</title>
</head>
<body>

  <div class="container mt-5" style="max-width: 900px">
    <?php
  if (!empty($_REQUEST['status']) && !empty($_REQUEST['message'])) {
    if ($_REQUEST['status'] == "success") {
      ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?=$_REQUEST['message']?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      <?php
    }
    else {
      ?>
      <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <?=$_REQUEST['message']?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      <?php
    }
  }
    ?>
    <div class="card mb-3 p-3" style="max-width: 500px;">
      <p class="card mb3 p-3">Create new user</p>
      <form action="teacher_create.php" method="post">
        <div class="mb-3">
          <label for="name" class="form-label">Name</label>
          <input type="text" name="name" class="form-control" id="name">
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email address</label>
          <input type="email" name="email" class="form-control" id="email">
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" name="password" class="form-control" id="password">
        </div>
        <div class="mb-3">
          <label for="role" class="form-label">Role</label>
          <select name="role" id="role">
            <option value="" disabled="disabled">Role</option>
            <option value="teacher">Teacher</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>

  <a href="/tope-portal/admin/student_crud/index.php">Add Student</a>
  <br>
  <a href="/tope-portal/admin/admin_create_subject.php">Create Subject</a>
  <div class="container my-5">

        <h2>List of Clients</h2>
         
        <br>
        <br>
        <table class="table table-bordered">

          <thead>

            <tr>
              <th>Id</th>
              <th>Name</th>
              <th>Username</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status</th>
              <th>Created At</th>
              <th>Actions</th>
            </tr>

          </thead>

          <tbody>

            <?php
              $con = mysqli_connect(hostname: "localhost", username: "root", password:"", database:"tope_portal");
              if($con) {
                $sql = "select * from users";
                $res = mysqli_query($con, $sql);
                if(mysqli_num_rows($res) != 0){
                    while ($row = mysqli_fetch_assoc($res)){
                    ?>
                    <tr>
                      <th><?=$row['id']?></th>
                      <td><?=$row['name']?></td>
                      <td><?=$row['username']?></td>
                      <td><?=$row['email']?></td>
                      <td><?=$row['role']?></td>
                      <td><?=$row['is_active']?></td>
                      <td><?=$row['created_at']?></td>
                      <td>
                        <a class="btn btn-warning" href="update.php?id=<?=$row['id']?>&&email=<?=$row['email']?>">Update</a>
                        <a class="btn btn-danger" href="delete.php?id=<?=$row['id']?>">Delete</a>
                      </td>
                    </tr>
                    <?php
                    }
                }
              }

            ?>
              
          </tbody>
        </table>

      </div>

<div>
</body>
</html>
