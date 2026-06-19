<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Document</title>
     <link rel="stylesheet" href="style.css">
</head>
<body class="all">
     
     <div class="card">
          <div style="font-size: 1.7em; margin: 5px; font-weight: bold;">
     <?php
          $r = $_POST["radius"];
          $pi = 3.14;
          $result = 4 * $pi * ($r ** 2);

          echo "สูตรการหาพื้นที่ผิวทรงกลมคือ : 4 x PI x รัศมี²" . "<br>";
          echo "พื้นที่ผิวทรงกลมคือ : " . $result . "<br>";
     ?>

     <a href="index.php" style="text-decoration: none; color: blue; display: flex; align-items: center; justify-content: center; margin-top: 25px;">กลับไปหน้าคำนวณ</a>
          </div>
     </div>
</body>
</html>