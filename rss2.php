<?php
include "config.php";
header('Content-Type: text/xml');
echo '<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0">
<channel>
<title>81ARABA RSS Yayını</title>
<description>Araç Kiralama Hizmetleri</description>
<link>http://81araba.com/</link>';
$sorgu = mysql_query("SELECT * FROM arac ORDER BY RAND() LIMIT 0,3");
	$a = 0;
while($icerik=mysql_fetch_array($sorgu)){

$adi = array(' Araç Kiralama',' Otomobil Kiralama',' Araba Kiralama');
echo '
<item>
<title>'.$icerik['il'].''.$adi[$a].'</title>

<link>http://81araba.com/'.$icerik['id'].'-'.strtolower($icerik['il']).'-arac-kiralama.html</link>

</item>';
$a++;
}
echo '</channel>
</rss>';
?>
