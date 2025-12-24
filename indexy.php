<?php
session_start();
$con = mysqli_connect("localhost","root","","phptutorials");
?>



<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اجراء من قبل الباحث</title>
    <style>
        /* Style inputs, select elements and textareas */
input[type=text], select, textarea{
  width: 100%;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
  resize: vertical;
}

/* Style the label to display next to the inputs */
label {
  padding: 12px 12px 12px 0;
  display: inline-block;
}

/* Style the submit button */
input[type=submit] {
  background-color: #04AA6D;
  color: white;
  padding: 12px 20px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  float: right;
}

/* Style the container */
.container {
  border-radius: 5px;
  background-color: #f2f2f2;
  padding: 20px;
}

/* Floating column for labels: 25% width */
.col-25 {
  float: left;
  width: 25%;
  margin-top: 6px;
}

/* Floating column for inputs: 75% width */
.col-75 {
  float: left;
  width: 75%;
  margin-top: 6px;
}

/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}

/* Responsive layout - when the screen is less than 600px wide, make the two columns stack on top of each other instead of next to each other */
@media screen and (max-width: 600px) {
  .col-25, .col-75, input[type=submit] {
    width: 100%;
    margin-top: 0;
  }
}
    </style>
</head>
<body>
    <div class="container">
          <div class="row">
            <div class="col-md-12">

                <?php 
                    if(isset($_SESSION['status']))
                    {
                        ?>
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong>مرحبا!</strong> <?php echo $_SESSION['status']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php
                         unset($_SESSION['status']);
                    }
                ?>
                <p1>ملع بيانات المفقود من قبل الباحث</p1>
        <h2>قم البحث قبل عملية الاضافة للتاكيد  <a href="http://localhost/searchA2.php">ابحث الان</a></h2>
   <form action="code2.php" method="POST">
    <div class="row">
      <div class="col-25">
        <label for="fname"></label>
      </div>
      <br>
      <div class="col-75">
        
        <input type="text" name="name" class="form-control" required placeholder="اسم الباحث">
      </div>
    </div>
       <div class="row">
      <div class="col-25">
        <label for="lname"></label>
      </div>
      <div class="col-75">
        <input type="text" name="li" class="form-control" required placeholder="اسم المفقود">
      </div>
    </div>
    
    <div class="row">
      <div class="col-25">
        <label for="lname"></label>
      </div>
      <div class="col-75">
        <input type="text" name="mather" class="form-control" required placeholder="اسم الام">
      </div>
    </div>
   
    <div class="row">
      <div class="col-25">
        <label for="lname"></label>
      </div>
      <div class="col-75">
        <input type="text" name="vil" class="form-control" required placeholder="منطقة المفقود">
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <label for="lname"></label>
      </div>
      <div class="col-75">
        <input type="text" name="place" class="form-control" required placeholder="مكان الميلاد">
      </div>
    </div>
      <div class="row">
      <div class="col-25">
        <label for="fname"></label>
      </div>
      <div class="col-75">
        <input type="text" name="bro" class="form-control" required placeholder="اسم احد الاخوة">
      </div>
    </div>
      <div class="row">
      <div class="col-25">
        <label for="fname"></label>
      </div>
      <div class="col-75">
        <input type="text" name="GR" class="form-control" required placeholder="اسم احد الجيران">
      </div>
    </div>
      <div class="row">
      <div class="col-25">
        <label for="fname"></label>
      </div>
      <div class="col-75">
        <input type="text" name="relation" class="form-control" required placeholder="صله القرابه">
      </div>
    </div>
      <div class="row">
      <div class="col-25">
        <label for="fname"></label>
      </div>
       <div class="col-75">
        <input type="text" name="live" class="form-control" required placeholder="مكان اقامة الباحث">
      </div>
    </div>
      <div class="row">
      <div class="col-25">
        <label for="fname"></label>
      </div>
      <div class="col-75">
        <input type="text" name="phone" class="form-control" required placeholder="الهاف">
      </div>
    </div>
      <div class="row">
      <div class="col-25">
        <label for="fname"></label>
      </div>
      <div class="col-75">
       <input type="text" name="email" class="form-control" required placeholder="ايميل">
      </div>
</div>
    <div class="row">
      <input type="submit" name="insert_data" value="ارسال">
    </div>
  </form>
</div>
 </div>
</body>
</html>