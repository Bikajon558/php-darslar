<?php
  if($_SERVER["REQUREST_METHOD"] == "POST"){
    $ism = $_POST["ism"];
    $familiya = $_POST["familiya"];
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <ul>
        <li><?php echo $ism ?> </li>
        <li><?= $familiya ?> </Li>
</ul>
</body>
</html>