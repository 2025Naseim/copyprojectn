<?php
session_start();
$con = mysqli_connect("localhost","root","","phptutorials");

if(isset($_POST['insert_data']))
{
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $li = mysqli_real_escape_string($con, $_POST['li']);
    $mather = mysqli_real_escape_string($con, $_POST['mather']);
    $vil = mysqli_real_escape_string($con, $_POST['vil']);
    $place = mysqli_real_escape_string($con, $_POST['place']);
    $bro = mysqli_real_escape_string($con, $_POST['bro']);
    $GR = mysqli_real_escape_string($con, $_POST['GR']);
    $relation = mysqli_real_escape_string($con, $_POST['relation']);
    $live = mysqli_real_escape_string($con, $_POST['live']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $email = mysqli_real_escape_string($con, $_POST['email']);

    $query = "INSERT INTO table2 (name, li,mather,vil,place,bro,GR,relation,live,phone,email) VALUES ('$name','$li','$mather','$vil','$place','$bro','$GR','$relation','$live','$phone','$email') ";
    $query_run = mysqli_query($con, $query);

    if($query_run)
    {
        $_SESSION['status'] = " تم ارسال بيانات بنجاح عزيزي" ;
        header("Location: indexy.php");
    }
    else
    {
        $_SESSION['status'] = "Data Not Inserted";
        header("Location: indexy.php");
    }
}

?>