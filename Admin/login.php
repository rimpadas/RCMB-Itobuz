<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json'); 

session_start();
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST['email']) || empty($_POST['password'])) {
        echo json_encode(["status" => "error", "message" => "Username or password missing."]);
        exit;
    }

    $useremail= mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    

    $sql = "SELECT * FROM admin_details WHERE email = '$useremail'";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo json_encode(["status" => "error", "message" => "Database query failed."]);
        exit;
    }
    

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['name'];
            $_SESSION['useremail'] = $row['email'];
            $_SESSION['userrole'] = $row['role'];

            echo json_encode(["status" => "success", "message" => "Login successful!", "redirect" => "index.php"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid password."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "User not found."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>