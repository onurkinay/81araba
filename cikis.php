<?php
session_start();
unset($_SESSION['firma']);
unset($_SESSION['admin']);
header("Location: index.php");

?>
