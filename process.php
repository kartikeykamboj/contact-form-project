<?php
session_start();

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $message = trim($_POST['message']);

    if(empty($name) || empty($email) || empty($message)){
        $_SESSION['error'] = "Invalid submission!";
    } else {

        $data = "Name: $name\nEmail: $email\nPhone: $phone\nMessage: $message\nDate: ".date("Y-m-d H:i:s")."\n------------------\n";

        file_put_contents("messages.txt", $data, FILE_APPEND);

        $_SESSION['success'] = "Form submitted successfully!";
    }

    header("Location: index.php");
}
?>