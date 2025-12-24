<?php
session_start();
$con = mysqli_connect("localhost","root","","phptutorials");

if(isset($_POST['insert_data']))
{
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $subject = mysqli_real_escape_string($con, $_POST['subjects']);
    $message = mysqli_real_escape_string($con, $_POST['messages']);
   

    $query = "INSERT INTO helping (name,email,subjects,messages) VALUES ('$name','$email','$subject','$message') ";
    $query_run = mysqli_query($con, $query);

    if($query_run)
    {
        $_SESSION['status'] = "تم العملية";
        header("Location: helping.php");
    }
    else
    {
        $_SESSION['status'] = "Data Not Inserted";
        header("Location: helping.php");
    }
}

?>