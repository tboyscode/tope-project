<?php
if(empty($_REQUEST['id'])) {
    header("location: index.php?status=failed&&message=NO ID specified for the request");
}
?>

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
      <p class="card mb3 p-3">Update user details</p>
      <form action="" method="post">
        <input type="text" name="id" value="<?= $_REQUEST['id']?>" hidden>
        <div class="mb-3">
          <label for="name" class="form-label">Name</label>
          <input type="text" name="name" class="form-control" id="name">
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email address</label>
          <input disabled type="email" name="email" value="<?=$_REQUEST['email']?>" class="form-control" id="email">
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
            <option value="student">Student</option>
          </select>
        </div>
        <button type="submit" name="btn_update" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>
</body>
</html>

<?php
if (isset($_POST['btn_update'])) {
    $status = "failed";
    $message = "unknown";
    if (!empty($_POST['name']) && !empty($_POST['id']) && !empty($_POST['password']) && !empty($_POST['role']) ) {
        $name = $_POST['name'];
        $id = $_POST['id'];
        $password = password_hash($_POST['password'], algo: PASSWORD_DEFAULT);  
        $role = $_POST['role'];

        $con = mysqli_connect(hostname: "localhost", username: "root", password:"", database:"tope_portal");
        if ($con) {
            $sql = "update users set name= '" . $name . "', password= '" . $password . "', role= '" . $role . "' where id = '" . $id . "'";
            if (mysqli_query($con, $sql)) {
                if(mysqli_affected_rows($con)) {
                $status = "success";
            $message = "User updated Successfully";
        } else $message = "Failed to update user";
    }else $message = "Failed to update user";
    }  else $message = "Database Connection Failed";
}else $message = "All fields are required";

 header("location: dashboard.php?status=" .$status. "&&message=" . $message);
}
?>