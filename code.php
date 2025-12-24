<?php
session_start();
$con = mysqli_connect("localhost","root","","phptutorials");

if(isset($_POST['insert_data']))
{
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $fam = mysqli_real_escape_string($con, $_POST['fam']);
    $mather = mysqli_real_escape_string($con, $_POST['mather']);
    $place = mysqli_real_escape_string($con, $_POST['place']);
    $vil = mysqli_real_escape_string($con, $_POST['vil']);
    $bro = mysqli_real_escape_string($con, $_POST['bro']);
    $GR = mysqli_real_escape_string($con, $_POST['GR']);
    $placenow = mysqli_real_escape_string($con, $_POST['placenow']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $email = mysqli_real_escape_string($con, $_POST['email']);

    $query = "INSERT INTO table1 (name,fam,mather,place,vil,bro,GR,placenow,phone,email) VALUES ('$name','$fam','$mather','$place','$vil','$bro','$GR','$placenow','$phone','$email') ";
    $query_run = mysqli_query($con, $query);

    if($query_run)
    {
        $_SESSION['status'] = "تم ارسال بيانات بنجاح";
        header("Location: indexz.php");
    }
    else
    {
        $_SESSION['status'] = "Data Not Inserted";
        header("Location: indexz.php");
    }
}

?>