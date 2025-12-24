<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>منصة بحث المفقودين</title>
  <style>
    body {
      font-family: 'Tahoma', sans-serif;
      background-color: #f0f2f5;
      margin: 0;
      padding: 0;
      direction: rtl;
    }
    header {
      background-color: #2c3e50;
      color: white;
      padding: 30px;
      text-align: center;
    }
    nav {
      background-color: #34495e;
      display: flex;
      justify-content: center;
      gap: 30px;
      padding: 15px;
    }
    nav a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      font-size: 16px;
    }
    .hero {
      text-align: center;
      padding: 60px 20px;
      background-color: #ecf0f1;
    }
    .hero h2 {
      font-size: 28px;
      margin-bottom: 20px;
    }
    .search-box {
      margin-top: 20px;
    }
    input[type="text"] {
      width: 60%;
      padding: 15px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      padding: 15px 25px;
      font-size: 16px;
      background-color: #2980b9;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .sections {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      padding: 40px 20px;
    }
    .card {
      background-color: white;
      width: 280px;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      text-align: center;
      border-radius: 8px;
    }
    .card h3 {
      margin-bottom: 10px;
      color:green;
    }
    footer {
      background-color: #2c3e50;
      color: white;
      text-align: center;
      padding: 20px;
    }
  </style>
</head>
<body>

  <header>
    <h1>منصة بحث المفقودين</h1>
    <p>نحن هنا لمساعدتك في العثور عن أحبائك</p>
  </header>

  <nav>
    <a href="page.html">الرئيسية</a>
    <a href="#">الإبلاغ عن مفقود</a>
    <a href="#">تم العثور عليهم</a>
    <a href="#">الدعم والمساعدة</a>
    <a href="#">تواصل معنا</a>
  </nav>

  <div class="hero">
    <h2>ابحث عن مفقود</h2>
   
  </div>

  <div class="sections">
    <div class="card">
      <h3>انا مفقود اريد اضافة بياناتي </h3>
       <p>  <a href="http://localhost/indexz.php">الان</a></p>
    </div>
    
    <div class="card">
      <h3>انا الباحث واريد اضافة بيانات المفقود</h3>
      <p>  <a href="http://localhost/indexy.php">لان</a></p>
    </div>
    </div>
  </div>
  <div class="sections">
    <div class="card">
      <h3>انا مفقود ابحث عن اهلي</h3>
       <p>  <a href="http://localhost/search2.php">الان</a></p>
    </div>
    
    <div class="card">
      <h3>انا الباحث وابحث عن المفقود</h3>
      <p>  <a href="http://localhost/search.php">لان</a></p>
    </div>
    </div>
  </div>
  <footer>
    <p>© 2025 منصة بحث المفقودين – جميع الحقوق محفوظة</p>
  </footer>

</body>
</html>
