<?php
$status = "failed";
$message = "unknown";
if (!empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['password']) && !empty($_POST['role']) ) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], algo: PASSWORD_DEFAULT);  
    $role = $_POST['role'];

 $con = mysqli_connect(hostname: "localhost", username: "root", password:"", database:"tope_portal");
 if ($con) {
    $sql = "INSERT INTO users (name, email, password, role) Values ('".$name."', '".$email."', '".$password."', '".$role."')";
    if(mysqli_query($con, $sql)){
        if (mysqli_affected_rows($con)) {
            $status = "success";
            $message = "User added Successfully";
        } else $message = "Failed to add user";
    }else $message = "Failed to add user";
    }  else $message = "Database Connection Failed";
}
 else $message = "All fields are required";

 header("location: dashboard.php?status=".$status."$$message=" . $message);
?>