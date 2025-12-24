<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>نموذج استفسار</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>استفسار</h2>

    <form action="helpingcode.php" method="POST">
        <label>الاسم</label>
        <input type="text" name="name" placeholder="اكتب اسمك">

        <label>البريد الإلكتروني</label>
        <input type="email" name="email" placeholder="example@email.com">

        <label>موضوع الاستفسار</label>
        <input type="text" name="subjects" placeholder="عنوان الاستفسار">

        <label>الرسالة</label>
        <textarea name="messages" rows="4" placeholder="اكتب استفسارك هنا"></textarea>

      <input type="submit" name="insert_data" value="ارسال">
        <p id="result"></p>
    </form>
</div>

<script src="script.js"></script>
</body>
</html>
