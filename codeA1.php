<?php
session_start();
$con = mysqli_connect("localhost","root","","phptutorials");

if(isset($_POST['insert_data']))
{
    $name = mysqli_real_escape_string($con, $_POST['firstname']);
    $last = mysqli_real_escape_string($con, $_POST['lastname']);
    $Age = mysqli_real_escape_string($con, $_POST['age']);
    $M = mysqli_real_escape_string($con, $_POST['mather']);
    $ID = mysqli_real_escape_string($con, $_POST['adress']);
    $PH = mysqli_real_escape_string($con, $_POST['	phone']);
  

    $query = "INSERT INTO villagea1 (firstname,lastname,age,mather,adress,phone) VALUES ('$name','$last','$Age','$M','$ID','$PH') ";
    $query_run = mysqli_query($con, $query);

    if($query_run)
    {
        $_SESSION['status'] = "تم  تحميل الملف بنجاح";
        header("Location: A1.php");
    }
    else
    {
        $_SESSION['status'] = "لم يتم  التحميل حاول مجدد";
        header("Location: A1.php");
    }
}

?>