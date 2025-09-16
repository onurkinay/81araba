<?php
session_start();
unset($_SESSION['firma']);
header("Location: index.php");

?>
