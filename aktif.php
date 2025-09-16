<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<?php
include "config.php";

$uye = $_GET['ka'];
  $kod = $_GET['kod'];
$sorgu = "UPDATE firma SET mailonay = '1' WHERE kod = '$kod' AND kullanici_adi = '$uye'";
$sorgu1 = mysql_query($sorgu);
if($sorgu1){
?> 

<script>alert("Üyeliğiniz mail kısmı onaylandı! 24 saat içinde yöneticiler tarafından hesabınız kontrol edilip onaylanacaktır.");
window.location="http://www.81araba.com";
</script>


<?php
}else{
	echo "Hata var!";
	
	}
 ?> 
