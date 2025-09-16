<?php

function seo($s) {
 $tr = array('ş','Ş','ı','I','İ','ğ','Ğ','ü','Ü','ö','Ö','Ç','ç','(',')','/',':',',');
 $eng = array('s','s','i','i','i','g','g','u','u','o','o','c','c','','','-','-','');
 $s = str_replace($tr,$eng,$s);
 $s = strtolower($s);
 $s = preg_replace('/&amp;amp;amp;amp;amp;amp;amp;amp;amp;.+?;/', '', $s);
 $s = preg_replace('/\s+/', '-', $s);
 $s = preg_replace('|-+|', '-', $s);
 $s = preg_replace('/#/', '', $s);
 $s = str_replace('.', '', $s);
 $s = trim($s, '-');
 return $s;
}
include ("config.php");

header('Content-type: text/xml');

        $domainadi = $_SERVER['SERVER_NAME'];

 echo "<?xml version='1.0' encoding='UTF-8'?>
<urlset
      xmlns='http://www.sitemaps.org/schemas/sitemap/0.9'
      xmlns:xsi='http://www.w3.org/2001/XMLSchema-instance'
      xsi:schemaLocation='http://www.sitemaps.org/schemas/sitemap/0.9
            http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd'>";

	$date = date("Y-m-d");

	$xml_ciktisi .= "<url>

                         <loc>http://".$domainadi."</loc>

	                   

	                              <changefreq>daily</changefreq>

	                              <priority>1</priority>

	                              </url>
";

$date = date("Y-m-d");

	$xml_ciktisi .= "<url>

                         <loc>http://".$domainadi."/kurumsal.html</loc>

	            

	                              <changefreq>daily</changefreq>

	                              <priority>1</priority>

	                              </url>
";

$date = date("Y-m-d");

	$xml_ciktisi .= "<url>

                         <loc>http://".$domainadi."/iletisim.html</loc>


	                              <changefreq>daily</changefreq>

	                              <priority>1</priority>

	                              </url>
";

$date = date("Y-m-d");

	$xml_ciktisi .= "<url>

                         <loc>http://".$domainadi."/login.php</loc>


	                              <changefreq>daily</changefreq>

	                              <priority>1</priority>

	                              </url>
";

$date = date("Y-m-d");

	$xml_ciktisi .= "<url>

                         <loc>http://".$domainadi."/firmakayit.php</loc>

	                     

	                              <changefreq>daily</changefreq>

	                              <priority>1</priority>

	                              </url>
";

$sayfalar = mysql_query("SELECT * FROM arac ORDER BY id DESC"); 

	while($dinamiklink = mysql_fetch_array($sayfalar))

	{

	  $id = $dinamiklink['id'];
$ad = seo($dinamiklink['aracadi']);
	  $dinamiktarih = date("Y-m-d");
$il1 = strtolower($dinamiklink['il']);
	  $xml_ciktisi .= "<url>

                         <loc>http://".$domainadi."/".$id."-".seo($il1)."-arac-kiralama.html</loc>

	            

	                              <changefreq>monthly</changefreq>

	                              <priority>0.5</priority>

	                              </url>
";

	}; 



	 $xml_ciktisi .= "</urlset>
";

	 echo $xml_ciktisi; ?>
