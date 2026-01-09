<?php
session_start();
session_destroy();
header("Location: stud_ad_login.php");
exit();
?>
