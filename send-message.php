<?php

include("../db.php");

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $message = $_POST['message'] ?? '';

    if(empty($name) || empty($email) || empty($phone) || empty($message))
    {
        header("Location: ../frontend/contact.html?error=empty");
        exit();
    }

    $sql = "INSERT INTO contact_message
            (name,email,phone,message)
            VALUES
            ('$name','$email','$phone','$message')";

    if(mysqli_query($conn,$sql))
    {
        header("Location: ../frontend/contact.html?success=1");
        exit();
    }
    else
    {
        header("Location: ../frontend/contact.html?error=db");
        exit();
    }
}
else
{
    header("Location: ../frontend/contact.html");
    exit();
}

?>