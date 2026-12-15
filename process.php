<?php
if (!isset($_POST['name'])|| !isset($_POST['salary'])){
    header('Location: index.php');
    exit;
}

$name = $_POST['name'];
$salary = $_POST['salary'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>ผลลัพธ์จาก POST</title>
</head>
<body>
 <h1>ผลลัพธ์จาก POST</h1>

 </p>
 <p>ชื่อ: <?= $name ?></p>
 <p>เงินเดือน: <?= $salary ?></p>
 <p><a href="index.php">กลับไปกรอกข้อมูล</a></p>
</body>
</html>