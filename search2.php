

<!doctype html>
<html dir="rtl">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Funda Of Web IT</title>
</head>
<body>

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card mt-4">
                    <div class="card-header">
                        <h4>نافذه للمفقود يبحث عن اسرتة </h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-7">

                                <form action="" method="GET">
                                    <div class="input-group mb-3">
                                        <input type="text" name="search" required value="<?php if(isset($_GET['search'])){echo $_GET['search']; } ?>" class="form-control" placeholder="ادخل اسم المفقود\او والدة المفقود">
                                        <button type="submit" class="btn btn-primary">بحث</button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card mt-4">
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>اسم الباحث</th>
                                    <th>اسم المفقود</th>
                                    <th>اسم والدة المفقود</th>
                                    <th>منطقة المفقود</th>
                                    <th>مكان الميلاد</th>
                                    <th>اسم احد الاخوه</th>
                                    <th> اسم الجار </th>
                                    <th>صلة القرابه</th>
                                    <th>مكات اقامة الباحث</th>
                                    <th>تلفون</th>
                                    <th>البريد</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $con = mysqli_connect("localhost","root","","phptutorials");

                                    if(isset($_GET['search']))
                                    {
                                        $filtervalues = $_GET['search'];
                                        $query = "SELECT * FROM table2 WHERE CONCAT(name,mather) LIKE '%$filtervalues%' ";
                                        $query_run = mysqli_query($con, $query);

                                        if(mysqli_num_rows($query_run) > 0)
                                        {
                                            foreach($query_run as $items)
                                            {
                                                ?>
                                                <tr>
                                                    <td><?= $items['id']; ?></td>
                                                    <td><?= $items['name']; ?></td>
                                                    <td><?= $items['li']; ?></td>
                                                    <td><?= $items['mather']; ?></td>
                                                    <td><?= $items['vil']; ?></td>
                                                    <td><?= $items['place']; ?></td>
                                                    <td><?= $items['bro']; ?></td>
                                                     <td><?= $items['GR']; ?></td>
                                                    <td><?= $items['relation']; ?></td>
                                                    <td><?= $items['live']; ?></td>
                                                    <td><?= $items['phone']; ?></td>
                                                    <td><?= $items['email']; ?></td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        else
                                        {
                                            ?>
                                                <tr>
                                                    <td colspan="4">لا يوجد اسم مطابق بهذا البحث</td>
                                                </tr>
                                            <?php
                                        }
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>