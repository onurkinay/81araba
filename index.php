<?php 
session_start();
include "config.php";


	$sql2 = mysql_query("SELECT * FROM firma WHERE sms = '1' OR sms = '2'");
	while($sat = mysql_fetch_array($sql2)){
		$firma = $sat['id'];

$timestamp = strtotime(date("d-m-Y")); 
$timestamp1 = strtotime($sat['smstarih']);
 
$fark =  $timestamp1 - $timestamp;
$bol = explode(".",($fark/60/60/24));

$kalangun = $bol[0]." gün"; // Yorumsuz o.O

if($kalangun == 0){
	
	$ekle = mysql_query("UPDATE firma SET sms = '0', smstarih = '' WHERE id = '$firma'");
	
	}
}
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
?>

<!DOCTYPE html>
<html lang="en-US">
  
  <head>
    <title>
      81 İlde Araç Kiralama- 81araba.com
    </title>
    <link rel="shortcut icon"type="image/x-icon"href="res/images/favicon.ico"/>
    <meta http-equiv="content-type"content="text/html; charset=UTF-8"/>
    <meta name="viewport"content="width=device-width, initial-scale=1">
    <meta name="google-site-verification" content="rbI_gu_OFduQJaI2NCDRlOInk5Dmylil8d2UMmON_s8" />
<meta name="description" content="81araba.com Tüm türkiyede araç kiralama hizmeti sağlayan bir hizmettir." />
		<meta name="keywords" content="araba kiralama, araç kiralama, oto kiralama, otomobil kiralama,81araba,81araba.com" />
		<meta name="robots" content="index,follow" />
<meta name="content-language" content="tr">
    <link rel="stylesheet"href="res/css/jquery-ui.css"type="text/css"media="all"/>
   <script src="http://code.jquery.com/jquery-1.9.1.js"></script>
<script src="http://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
<style>

</style>
<script language="javascript">
var UyeListesi = [
<?php $ilcek = mysql_query("SELECT * FROM il ORDER BY adi ASC"); while ($il11 = mysql_fetch_array($ilcek)){?>
"<?php echo $il11['adi']; ?>",
"İstanbul(Avrupa)",
"İstanbul(Asya)",
"İzmir, Çeşme",
"",
"",
"",

<?php }?>
""
];
$(function(){
    $("#to").autocomplete({
        source: UyeListesi
    });
})
</script>
    <link rel="stylesheet"href="res/css/style.css"type="text/css"media="all"/>
    <!--[if IE]>
<script type="text/javascript"src="res/js/html5.js">
</script>
<link rel="stylesheet"id="stylesheet-ie"href="res/css/css_ie.css"type="text/css"media="all"/>
<![endif]-->
  </head>
  <body class="right-slider one-column">
    <div id="conteiner">
      <div id="branding">
        <div id="branding-content">
          <div class="title-content">
            <a href="index.php"title="">
              <img class="site-logo"src="res/images/thumb.png"alt=""/>
            </a>
            <h1 class="site-title">
              <a href="index.php"title="">
                81Araba
              </a>
            </h1>
          </div>
          <div class="access-content">
            <ul>
              <li class="current_page_item">
                <a href="index.php"title="">
                  Ana Sayfa
                </a>
              </li>
              <li>
                <a href="http://81araba.com/kurumsal.html"title="">
                  Hakkımızda
                </a>
              </li>
              <li>
                <a href="http://81araba.com/iletisim.html"title="">
                  İletişim
                </a>
              </li>
            </ul>
          </div>
          <!--.access-->
          <div class="menus-content">
            
            <div class="member">
              
              	<?php $firma = $_SESSION['firma']; if(empty($firma)){ ?>
					  <span class="sign_in">
                <a class="sign_button tab_link_button" href="login.php"title="">
                  Firma Giriş
                </a>
              </span>
              <span class="register">
                <a class="sign_button tab_link_button"href="firmakayit.php"title="">
                  Firma Kayıt
                </a>
						<?php }else{?>
							
							
							  <span class="sign_in">
                <a class="sign_button tab_link_button"href="firma/index.php?sayfa=anasayfa"title="">
                  Firma Paneli
                </a>
              </span>
              <span class="register">
                <a class="sign_button tab_link_button"href="cikis.php"title="">
                  Çıkış
                </a>
						<?php	}?>
						
              
            </div>
          </div>
        </div>
        <!--#branding-content-->
        <div class="clear">
        </div>
      </div>
      <!--#branding-->
      <div id="slider">
        <div id="slider-img">
          <ul class="slides">
            <li>
              <img src="res/images/slider1.jpg"alt=""/>
            </li>
            <li>
              <img src="res/images/slider3.jpg"alt=""/>
            </li>
            <li>
              <img src="res/images/slider2.jpg"alt=""/>
            </li>
          </ul>
          <div id="slider-pattern">
          </div>
        </div>
        <div id="slider-content">
          <form id="slider-form" method="get" class="main-form" action="ara.php?teslim=faketmez&filtre=fazlaz&kat=1">
            <div id="book_car_content"class="content-form ">
              <div class="location-block">
               
              
              </div>
              <div class="form-block car-type" >
                <h3>
                 Nerede araç arıyorsunuz?
                </h3>
                <div class="car-type-select" width="150px" style="z-index:100;">
                <input type="text" value="" name="il" id="to" style="text-align:center;" placeholder="Buraya il yazınız" >
                </div>
              </div>
             
              <div class="form-block form-submit">
                <input class="orange_button form-continue"type="submit"value="Araç Bul"/>
              </div>
            </div>
            <div class="clear">
            </div>
          </form>
          <div id="slider-post">
            <div class="post">
              <div class="entry-header">
                <h3 class="entry-format">
                  81 İlde Araç Kiralama Hizmeti
                </h3>
              </div>
              <div class="entry-content">
                Türkiyenin her yerinde yan taraftaki arama motoru ile anında istediğiniz arabayı bulup kiralayabilirsiniz!
              </div>
            </div>
          </div>
          <div id="slider-front-img">
            <img src="res/images/slider_front_img_right.png"alt=""/>
          </div>
        </div>
      </div>
      <!--#slider-->
      <div id="main">
        <div id="primary">
						        <script type="text/javascript" src="http://firmasayfalarim.com/js/jquery172.js" ></script>
<style>
#ticker {
	height: 32px;
	overflow: hidden;
	margin-top:-100px;
	width:900px;
	
	    border-style: dashed;
      border-width: 1px;
      border-color: #9EA5A5;
}
#ticker li {
	height: 32px;
	margin-top:5px;
	text-align:center;
	color:red;
}
#ticker li span {
font-size: 14px;
font-weight: bold;
color: #900;
width: 65px;
height:32px;
font-family:Calibri;
margin-right:5px;
}
</style>

<div style="background:url(../images/v3/newsticker.png) no-repeat center; float:left; width: 970px; padding-top:10px; padding-left:25px">
<ul id="ticker">                                  
	 
	 <?php $q = mysql_query("SELECT * FROM firma ORDER BY id DESC LIMIT 0,7"); while($sat = mysql_fetch_array($q)){ ?>
                                      <li><strong>"<?php echo $sat['firma_adi']; ?>"</strong> <?php echo $sat['il']; ?> İlimize Araçlarını ekledi.</li>
           <?php }?>
                   
</ul>
</div>
    

<script>

	function tick(){
		$('#ticker li:first').slideUp( function () { $(this).appendTo($('#ticker')).slideDown(); });
	}
	setInterval(function(){ tick () }, 4000);


</script></div>
          <div class="clear">
          </div>
          <div id="content">

            <div class="post">
              <div class="entry-header">
                <h3 class="entry-format">
                  Tüm Türkiyeye Araç Kiralama Hizmeti Sağlıyoruz! 100'den Fazla Firma Binlerce Araç!
                </h3>
              </div>
              <div class="entry-content">
               Tüm firmaları bir araya topladık. Binlerce araç arasından istediğiniz arabayı seçebilir rezarvasyon için başvurabilirsiniz. Şikayet hattımızdan rezarvasyon ve firma şikayetinde bulunabilirsiniz. Rezarvasyon yaptıgınızda en kısa zamanda firma sizinle iletişime geçecektir. Hatta firma numarasını arayarakta bilgi alabilirsiniz!
              </div>
              
            </div>
          </div>
          <aside id="secondary"class="features">
            <div class="feature-single">
              <img class="feature-title-img"src="res/images/2-icon.png"alt=""/>
              <div class="feature-title">
                Şikayet Destek Hattı
              </div>
              <div>
                Bizi arayıp firmalar hakkında şikayette bulanabilirsiniz. Bizde şikayetiniz doğrultusunda firmanın sitemizde barınmasına son veririz.
              </div>
            </div>
            <div class="feature-single">
              <img class="feature-title-img"src="res/images/1-icon.png"alt=""/>
              <div class="feature-title">
               Araç Çeşitliliği
              </div>
              <div>
                100 Den fazla firma ve binlerce araç barındırıyoruz. İstediğiniz aracı kiralayacagınızdan emin olabilirsiniz. Tek yapmanız gereken üst taraftan arama yapmak.
              </div>
            </div>
            <div class="feature-single">
              <img class="feature-title-img"src="res/images/3-icon.png"alt=""/>
              <div class="feature-title">
                Aracı Oluyoruz
              </div>
              <div>
               Firmaları içimizde barındırıyoruz. Sadece size araç bulmanızda aracı oluyoruz. Araç kiralama ücreti ödemesi ve araç teslimi gibi işlemler firmadan sorumludur. Eğer bu tarz sorunlar cıkarsa destek hattımızı arayıp yardım alabilirsiniz.
              </div>
            </div>
          </aside>
         
          <div class="clear">
			     <aside class="sidebar-right" style="margin-bottom:0px;">
					 <?php 
					 $sql = mysql_query("SELECT * FROM arac ORDER BY id DESC LIMIT 0,4 ");
					 
					 while($cek = mysql_fetch_array($sql)){ 
						 $il = $cek['il'];
						 	$id = $cek['id'];
						$araba3 = mysql_query("SELECT * FROM resim WHERE arac = '$id' ORDER BY id DESC LIMIT 0,1 ");
						$cek2 = mysql_fetch_array($araba3);
						 ?>
                <div class="widget" style="">
                    <h3 class="widget-title"><img src="http://81araba.com/img/ico.png"alt=""/><a href="<?php echo $cek['id']; ?>-<?php echo strtolower($cek['il']); ?>-arac-kiralama.html"><?php echo $il. " "; ?> Araç Kiralama</a></h3>
                  <div class="widget-content"><a href="<?php echo $cek['id']; ?>-<?php echo strtolower($cek['il']); ?>-arac-kiralama.html">
                 <center> <img src="resim/<?php echo $cek2['resim']; ?>" width="180" height="120" /></center>
                  
                  </a></div>
                </div>
               
                  
             <?php } ?>
               
            </aside>
            
                <aside class="sidebar-right" style="margin-bottom:0px;">
            <div class="widget" style="width:910px;">
                    <h3 class="widget-title"><img src="http://81araba.com/img/ico.png"alt=""/>Reklamlar</h3>
                  <div class="widget-content">
                   <img src="img/1.png" alt="rent a car"><br>
 <a target="_blank"  href="http://www.vestrentacar.com/"><img src="http://otokiralamafirmalari.com/reklam/ankarawest.gif" alt="vest rent a car"></a>
                  </div>
                </div>
            </aside>
            
       
            <div class="clear"></div>
          </div>
        </div>
      </div>
      <div class="clear">
      </div>
      <footer id="footer">
        <div id="footer-menu"class="footer-content">
          <div class="widget-area">
            <div class="clear">
            </div>
            <div class="footer-nav footer-widget-single">
              <h3 class="widget-title">
                Son Eklenenler
              </h3>
              <ul>
				  <?php $sqlcek = mysql_query("SELECT * FROM arac ORDER BY id DESC LIMIT 0,5");
							while($cek = mysql_fetch_array($sqlcek)){
								?>
								
								
								   <li>
                  <a href="<?php echo $cek['id'];  ?>-<?php echo seo($cek['il']);  ?>-araba-<?php echo seo($cek['aracadi']); ?>-kiralama.html" title="">
                   <?php echo $cek['aracadi']; ?>
                  </a>
                </li>
			<?php					
								}
							 ?>
             
               
              </ul>
            </div>
            <div class="footer-nav footer-widget-single">
              <h3 class="widget-title">
              Kiralık Araç
              </h3>
              <ul>
                 <?php $sqlcek = mysql_query("SELECT * FROM arac ORDER BY RAND() LIMIT 0,5");
							while($cek = mysql_fetch_array($sqlcek)){
								?>
								
								
								   <li>
                  <a href="<?php echo $cek['id'];  ?>-<?php echo seo($cek['il']);  ?>-araba-<?php echo seo($cek['aracadi']); ?>-kiralama.html" title="">
                   <?php echo $cek['aracadi']; ?>
                  </a>
                </li>
			<?php					
								}
							 ?>
             
               
              </ul>
            </div>
            <div class="footer-nav footer-widget-single">
              <h3 class="widget-title">
               Sayfalar
              </h3>
              <ul>
                <li>
                  <a href="#"title="">
                 Anasayfa
                  </a>
                </li>
                <li>
                  <a href="kurumsal.html"title="">
                    Hakkımızda
                  </a>
                </li>
                <li>
                  <a href="iletisim.html"title="">
                   İletişim
                  </a>
                </li>
              </ul>
            </div>
            <div class="recent_tweets footer-widget-single">
              <h3>
                Recent tweets
              </h3>
              <div class="recent_tweets_content">
                <a href="#"title="">
                  @anonimcpt
                </a>
               Yazarak twitter üzerinden sitemiz hakkında yorum yapabilirsiniz
              </div>
              <div class="recent_tweets_url">
                <a href="#"title="">
                  #81araba 
                </a> hashtag kullanarak ta twitter da yorum yapabilirsiniz
              </div>
              <div class="recent_tweets_time">
                27.02.2014 10:54
              </div>
            </div>
            <div class="support footer-widget-single">
              <img src="res/images/support-icon.png"alt=""/>
              <div class="title">
                Müşteri Destek Hattı
              </div>
              <div class="phone">
                +90(543)252-00-89
              </div>
              <div class="email">
                <a href="#"title="">
                  info@81araba.com
                </a>
              </div>
            </div>
            <div class="social-plugins">
              <div class="fcbk_like">
                
              </div>
              <div class="twitter_like">
                
               
              </div>
              <div class="google_plus_one">
                <div class="g-plusone"data-size="medium">
                </div>
                <script type="text/javascript">
                  (function(){
                    var po=document.createElement('script');
                    po.type='text/javascript';
                    po.async=true;
                    po.src='../../../plus.google.com_443/res/js/plusone.html';
                    var s=document.getElementsByTagName('script')[0];
                    s.parentNode.insertBefore(po,s)}
                  )();
                </script>
              </div>
            </div>
            <div class="clear">
            </div>
          </div>
          <!--#footer-content-->
        </div>
        <div id="footer-content">
          <div class="company-name">
           81Araba.com Tüm Hakları Saklıdır.
          </div>
        </div>







<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-48655323-1', '81araba.com');
  ga('send', 'pageview');

</script>









        <!--#footer-content-->
      </footer>
      <!--end:footer-->
    </div>
    <!--end:conteiner-->
    <script type="text/javascript"src="res/js/jquery-1.10.1.min.js">
    </script>
    <script type="text/javascript"src="res/js/jquery-migrate-1.2.1.min.js">
    </script>
    <script type="text/javascript"src="res/js/jquery-ui.js">
    </script>
    <!--[if IE]>
<script type="text/javascript"src="res/js/placeholder_ie.js">
</script>
<![endif]-->
  <script type="text/javascript"src="res/js/jquery.meio.mask.js">
  </script>
  <script type="text/javascript"src="res/js/custom-form-elements.js">
  </script>
  <script type="text/javascript"src="res/js/jquery.selectbox-0.2.min.js">
  </script>
  <script type="text/javascript"src="res/js/jquery.blueberry.js">
  </script>
  <script type="text/javascript"src="res/js/script.js">
  </script>
  </body>
  
</html>
