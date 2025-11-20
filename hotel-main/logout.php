<?php
include 'config.php';
session_destroy();
header("Location: /hotel-main/index.php");
exit;
?>
