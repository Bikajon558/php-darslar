<?php
session_start();
if(!isset($_SESSION['user'])){
    header(header: "Location: login.php");
    exit;
}
?>
<h1>Xush kelibsiz, <?php echo $_SESSION['user']; ?>!</h1>