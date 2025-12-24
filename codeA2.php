<?php
session_start();
$con = mysqli_connect("localhost","root","","phptutorials");

if(isset($_POST['insert_data']))
{
    $name = mysqli_real_escape_string($con, $_POST['firstname']);
    $last = mysqli_real_escape_string($con, $_POST['lastname']);
    $Name = mysqli_real_escape_string($con, $_POST['name']);
    $P= mysqli_real_escape_string($con, $_POST['place']);
    $ID = mysqli_real_escape_string($con, $_POST['adress']);
    $PH = mysqli_real_escape_string($con, $_POST['phone']);
  

    $query = "INSERT INTO villagea2 (firstname,lastname,name,place,adress,phone) VALUES ('$name','$last','$Name','$P','$ID','$PH') ";
    $query_run = mysqli_query($con, $query);

    if($query_run)
    {
        $_SESSION['status'] = "تم  تحميل الملف بنجاح";
        header("Location: A2.php");
    }
    else
    {
        $_SESSION['status'] = "لم يتم  التحميل حاول مجدد";
        header("Location: A2.php");
    }
}

?>