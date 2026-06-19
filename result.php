<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Document</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
     

     <!-- ไม่เกี่ยวกับงาน -->
      
     <?php
          $n = $_POST["sigma"];
          $s1 = $_POST["s1"];
          $s2 = $_POST["s2"];

          echo "ชื่อนักศึกษา : " . $n . "<br>";
          echo "คะแนนช่อง 1 : " . $s1 . "<br>";
          echo "คะแนนช่อง 2 : " . $s2 . "<br>";

          $total = $s1 + $s2;
          echo "คะแนนรวม : " . $total . " คะแนน" . "<br>";
     ?> 

     <a href="index.php">กลับไปหน้าคำนวณ</a>

     <!-- ไม่เกี่ยวกับงาน -->
     
</body>
</html>