<?php 
$baglanti = @mysql_connect('localhost', 'arabacom_root', 'Z~9Ta&EyM*1D');
$veritabani = @mysql_select_db('arabacom_81');

$admin = "admin";
$adminsifre = "admin";
 
mysql_query("SET NAMES UTF8");


	$sqlayar = mysql_query("SELECT * FROM ayar");
	 $satirayar = mysql_fetch_array($sqlayar);
$title = $satirayar['title'];
$desc = $satirayar['desc'];
$keywords = $satirayar['keywords'];
$yazi = $satirayar['anasayfa_yazi'];
?>
