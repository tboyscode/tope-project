<?php

require_once "../config.php";

$name = "";
$department = "";

$errorMessage = "";
$succesMessage="";




if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST["name"];
    $department = $_POST["department"];

    // Get data from form
$name = trim($_POST['name']);

// Check if email exists
$check = $pdo->prepare("SELECT id FROM subjects WHERE name = :name LIMIT 1");
$check->execute(['name' => $name]);

if ($check->rowCount() > 0) {
    echo "Subject already exists. Please use another name.";
    echo "<a href='/tope-portal/admin/subjects.php'> Back </a>";
    exit;
}

    do {
        if (empty($name) || empty($department)) {
            $errorMessage = "All the fields are required";
            break;
        }

        // add new teacher
        $sql = "INSERT INTO subjects (name, department) " .
        "VALUES ('$name','$department')";
        $result = $pdo->query($sql);

        if (!$result) {
            $errorMessage = "Invalid Query: " . $pdo->error;
            break;
        }

        $name= "";
        $department="";

        $successMessage = "Subject added correctly";

        header("Location: /tope-portal/admin/subjects.php");
        exit;


    } while (false);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <title>Add Subject</title>
</head>
<body>
    <div class="container my-5">
        <h2>New Subject</h2>

        <?php
        if ( !empty($errorMessage)) {
            echo "
            <div class='alert alert-warning alert-dismissible fade show' role='alert'>
                <strong>$errorMessage</strong>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>
            ";
        }
        ?>

        <form action="" method="POST">
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Name</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="name" value="<?php echo "$name " ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Department</label>
                <div class="col-sm-6">
                    <select name="department" id="">
                        <option value="" disabled="disabled">Department</option>
                        <option value="Science">Science</option>
                        <option value="Art">Art</option>
                        <option value="Commercial">Commercial</option>
                    </select>
                </div>
            </div>
            

            <?php
            if (!empty($successMessage)) {
                echo '
            <div class="row mb-3">
                <div class="offset-sm-3 col-sm-6">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Client added Successfully</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            </div>';
            }
            ?>

            <div class="row mb-3">
                <div class="offset-sm-3 col-sm-3 d-grid">
                    <button type="submit" class="btn btn-primaty">Submit</button>
                </div>
                <div class="col-sm-3 d-grid">
                   <a class="btn btn-outline-primary" href="/tope-portal/admin/dashboard.php" role="button">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</body>
</html>