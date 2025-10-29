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
    <a href="/tope-portal/admin/dashboard.php">Back to Admin dashboard</a>

    <div class="card mb-3 p-3" style="max-width: 500px;">
      <p class="card mb3 p-3">Create Student</p>
      <form action="create.php" method="post">
        <div class="mb-3">
          <label for="name" class="form-label">Name</label>
          <input type="text" name="name" class="form-control" id="name">
        </div>
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="username" name="username" class="form-control" id="username">
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" name="password" class="form-control" id="password">
        </div>
        <div class="mb-3">
          <label for="role" class="form-label">Role</label>
          <select name="role" id="role">
            <option value="" disabled="disabled">Role</option>
            <option value="student">Student</option>
          </select>
        </div>
        <div class="mb-3">
          <label for="class" class="form-label">Class</label>
          <select name="class" id="class">
            <option value="" disabled="disabled">Class</option>
            <option value="Jss1">Jss1</option>
            <option value="Jss2">Jss2</option>
            <option value="Jss3">Jss3</option>
            <option value="Sss1">Sss1</option>
            <option value="Sss2">Sss2</option>
            <option value="Sss3">Sss3</option>
          </select>
        </div>
        <div class="mb-3">
          <label for="department" class="form-label">Department</label>
          <select name="department" id="department">
            <option value="" disabled="disabled">Department</option>
            <option value="Science">Science</option>
            <option value="Art">Art</option>
            <option value="Commercial">Commercial</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>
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