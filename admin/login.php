<?php
include("../config.php");
session_start();
ob_start();
$sql = mysql_query("SELECT* FROM admin WHERE id = '1'");
$cek = mysql_fetch_array($sql);
$admin = $cek['admin'];
$adminsifre = $cek['sifre'];
if(($_POST["login"]==$admin) and (md5($_POST["pass"]) == $adminsifre)){
$_SESSION["admin"] = "true";

header("Location:index.php");
}else{
echo "Kullancı Adı veya Şifre Yanlış.<br>";
echo "Giriş sayfasına yönlendiriliyorsunuz.";
header("Refresh: 2; url=index.php");
}
ob_end_flush();
?>
