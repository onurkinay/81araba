				<?php
				 error_reporting(0);
				 session_start();
				
				 include "config.php"; 
				 require_once('recaptchalib.php');
  $publickey = "6Lf6Gu8SAAAAAG6s8dbRD8w_3CMsIttswIaGLlCH";
  $privatekey = "6Lf6Gu8SAAAAAPrqgLk3OPS34RnfuVfXWLp6AzBd";
				 
				 ?>
				
	
<!DOCTYPE html>
<html>
<head>
	<!-- Define Charset -->
	<meta charset="utf-8">
	
	<!-- Page Title -->


	<!-- Responsive Metatag -->
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
		<title>Firma Kayıt - <?php echo $title; ?></title>
	   	<meta name="description" content="<?php echo $desc; ?>" />
		<meta name="keywords" content="<?php echo $keywords; ?>" />
		<meta name="robots" content="index,follow" />
		<meta charset="utf-8">
	<!-- CSS -->
	<link rel="stylesheet" href="css/bootstrap.css"/>
	
	<!-- Slider Revolution -->
	<link rel="stylesheet" href="plugins/revolution/css/settings.css">
					  
    <!-- Font icons -->
    <link rel="stylesheet" href="css/fontello.css" >
    <!--[if IE 7]>
    <link rel="stylesheet" href="css/fontello-ie7.css" ><![endif]-->
	<link rel="stylesheet" href="css/styles.css" />
	<link rel="stylesheet" href="css/media-queries.css" />

	<!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
	<!--[if lt IE 9]>
		<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>        
	<![endif]-->

	<!-- Media queries -->
	<!--[if lt IE 9]>
		<script src="http://css3-mediaqueries-js.googlecode.com/svn/trunk/css3-mediaqueries.js"></script>
	<![endif]-->
</head>

<body>

	<header>
		<!-- begin Top Bar -->
		<div class="topbar" >
		<div class="container">
			<div class="row">
				<div class="col-md-8">
					<ul id="topmenu">
						
						<?php $firma = $_SESSION['firma']; if(empty($firma)){ ?>
						<li><a href="login.php">Firma Giriş</a></li>
						<li><a href="firmakayit.php">Firma Kayıt</a></li>
						<?php }else{?>
							<li><a href="firma">Firma  Paneli</a></li>
							<li><a href="cikis.php">Çıkış</a></li>
						<?php	}?>
						
						
						
						</ul>
					<div class="clearfix"></div>
				</div>
				
			</div>

		</div>
		</div>
		<!-- end Top Bar -->


		<!-- begin NavBar -->
		<nav class="navbar" role="navigation">
		<div class="container">
			<!-- Brand and toggle get grouped for better mobile display -->
			<div class="navbar-header">
				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
					<span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
				<a class="navbar-brand" href="index.php"><img src="img/logo.png" alt="otoarac-kiralama.net"></a>
			</div>

			<!-- Collect the nav links, forms, and other content for toggling -->
			<div class="collapse navbar-collapse navbar-ex1-collapse">
				<ul class="nav navbar-nav">
					<li class="active"><a href="index.php">Ana Sayfa</a></li>
					
					<li ><a href="kurumsal.html">Hakkımızda</a></li>
					
                    <li ><a href="iletisim.html">İletişim</a></li>					
					
				</ul>
				
			</div><!-- /.navbar-collapse -->
		</div>
		</nav>
		<!-- end NavBar -->

		<!-- begin Sub Bar -->
		
		<!-- end Sub Bar -->
			
	

	</header>
	<!-- End header -->



	<section id="contact">

		<!-- Map -->
		</br></br>
		<!-- end map -->
		
<script>

    function kontrol(){

	
	if(document.form1.ka.value=="")
	{
		alert("Lütfen kullanıcı adını boş bırakmayın.");
		return false;
		
}

if(document.form1.sifre.length < 5)
	{
		alert("Şifrenizi en az 5 karakter olarak giriniz.");
	
	return false;
		
}

if(document.form1.sifre.value=="")
	{
		alert("Şifre Boş");
	
	return false;
		
}
if(document.form1.tel.value=="")
	{
		alert("Telefon numaranızı boş bırakmayın");
	
	return false;
		
}

if(document.form1.gsm.value=="" || document.form1.gsm.value=="539xx (Başına 0 Koymadan Yazınız)")
	{
		alert("Telefon numaranızı boş bırakmayın");
	
	return false;
		
}

if(document.form1.firad.value=="")
	{
		alert("Lütfen firma adını boş bırakmayın");
	
	return false;
		
}



	
	var text = document.form1.gsm.value;
 if(text.length < 10) { alert('GSM numaranız en az 10 karakter olmalıdır.');
		return false;
		}
		
		var text = document.form1.firad.value;
 if(text.length < 10) { alert('Firma adı en az 10 karakter olmalıdır.');
		return false;
		}
	
	
	 var text = document.form1.sifre.value;
 if(text.length < 5) { alert('Şifreniz en az 5 karakter olmalıdır.');
	 
		return false;
		}
		if(document.form1.adres.value=="")
	{
		alert("Adres Boş");
	
	return false;
		
}


			
	
}
 function isNumber(evt)
      {
         var charCode = (evt.which) ? evt.which : event.keyCode
         if (charCode == 32)
      {
		  alert("Kullanıcı adında boşluk bulunmaz.");
            return false;

         return true;
      }
  }

</script>
		<div class="container">	
			<div class="row pagetitle">
				<div class="col-xs-12">
					<h2>Firma Kaydı</h2>
				</div>
			</div>	

			<?php
			$uyekayit = $_POST['ka'];
			if(!empty($_POST['sifre']) AND $_POST['sifre'] != $_POST['sifretek']){
				
				echo "Şifreler Uyuşmuyor</br>";
				 unset($uyekayit);
				 unset($_POST['ka']);
				
				}else{}
			if(empty($uyekayit)){
			?><script>
			
	
			</script>
			
		<form name="form1" role="form" action="" method="post"  onsubmit="return kontrol()">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label for="name">Kullanıcı Adı:</label>
							<input class="form-control" id="name" onkeypress="return isNumber(event)" onBlur=""  name="ka">
						</div>
						
							<div class="form-group">
							<label for="name">Ad Soyad:</label>
							<input class="form-control" id="name" onkeypress="" onBlur=""  name="adsoyad">
						</div>

					
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label for="email">Şifre:</label>
							<input class="form-control" type="password" min="5" id="email" onBlur="" name="sifre" />
						</div>
						<div class="form-group">
							<label for="phone">Şifre Tekrari:</label>
							<input class="form-control" type="password" id="phone" min="5" onBlur="" name="sifretek" />
						</div>	
					</div>
						
					<div class="col-md-6">
						
						<div class="form-group">
							<label for="phone">GSM No(Rezervasyonlarınızın bilgilendirmesi içindir + Sms Onayı):</label>
							<input class="form-control" id="phone" onBlur="" maxlength="10" placeholder="539xx (Başına 0 Koymadan Yazınız)" name="gsm" />
						</div>	
							<div class="form-group">
							<label for="phone">Firma Telefonu:</label>
							<input class="form-control" id="phone" onBlur="" name="tel" />
						</div>	
						</div>
					
					<div class="col-md-6">
						
					
						
						<div class="form-group">
							<label for="phone"><strong>Araçlarınızı Kiralatacağınız İl:</strong></label>
							<select class="form-control" name="il">
<?php
						$sql = mysql_query("SELECT * FROM il ORDER BY adi ASC");
while($satir = mysql_fetch_array($sql)) { ?>
	
	 <option value="<?php echo $satir['adi']; ?>"><?php echo $satir['adi']; ?></option><?php
}  
						?>
</select> 
						</div>	
						<div class="form-group">
							<label for="email">Firma Adı:</label>
							<input class="form-control" id="email" onBlur="" name="firad">
						</div>
					</div>
					<div class="col-md-6">
						
						<div class="form-group">
							<label for="email">Firma Adresi:</label>
							<input class="form-control" id="phone" onBlur="" name="adres">
						</div>
					
					</div>
					
						<div class="col-md-6">
						
					
						<div class="form-group">
							<label for="email">Doğrulama Kodu: (İki Kelime Arası Boşluk Bırakın)</label>
						<?php echo	recaptcha_get_html($publickey); ?>
						</div>
					
					</div>
					
					
					
				
					
					<?php }else{
						
						  $resp = recaptcha_check_answer ($privatekey,
                                $_SERVER["REMOTE_ADDR"],
                                $_POST["recaptcha_challenge_field"],
                                $_POST["recaptcha_response_field"]);

  if (!$resp->is_valid) { 
	  
	  echo "Doğrulama kodu hatalı. Lüftfen tekrar girin.";
	  
  }else{
						
						
						$ka = mysql_real_escape_string($_POST['ka']);
					
						$sifre = md5(mysql_real_escape_string($_POST['sifre']));
						$firmadi = mysql_real_escape_string($_POST['firad']);
						$adres = mysql_real_escape_string($_POST['adres']);
						$tel = mysql_real_escape_string($_POST['tel']);
						$gsm = mysql_real_escape_string($_POST['gsm']);
						$adsoyad = mysql_real_escape_string($_POST['adsoyad']);
						$il = mysql_real_escape_string($_POST['il']);
						
						$kod = rand(10000,99999);
					
							if(!is_numeric($tel)){
								
								echo "Telefon numarasını sayısal olarak giriniz";
								exit();
								
								}
						if(empty($ka) OR empty($sifre) OR empty($firmadi) OR empty($adres) OR empty($tel) OR empty($il)){
							
							
							echo "</br>Lüften formu tamamını doldurun.";
							
							}
						
						
						else{
						$benzeruye = mysql_num_rows(mysql_query("SELECT * FROM firma WHERE kullanici_adi = '$ka' "));
						if($benzeruye == 0)
						{
$tarih = date('d-m-Y', strtotime('+3 month'));
	$ekle = mysql_query("insert into firma values('', '$ka', '$adsoyad' , '$sifre',  '$firmadi', '$adres',  '$tel','$gsm' , '$il', '0', '$kod', '0', '$tarih', '0', '')");

if($ekle){
	
function sendRequest($site_name,$send_xml,$header_type) {

            //die('SITENAME:'.$site_name.'SEND XML:'.$send_xml.'HEADER TYPE '.var_export($header_type,true));

            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL,$site_name);

            curl_setopt($ch, CURLOPT_POST, 1);

            curl_setopt($ch, CURLOPT_POSTFIELDS,$send_xml);

            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST,1);

            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER,0);

            curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);

            curl_setopt($ch, CURLOPT_HTTPHEADER,$header_type);

            curl_setopt($ch, CURLOPT_HEADER, 0);

            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);

            curl_setopt($ch, CURLOPT_TIMEOUT, 120);

            $result = curl_exec($ch);

            return $result;

}
 

$username   = '5432520089';

$password   = 'qwerty123456';

$orgin_name = 'SEKSENBIR';

 

$xml = <<<EOS

                    <request>

                            <authentication>

                                   <username>{$username}</username>

                                    <password>{$password}</password>

                            </authentication>

 

                            <order>

                                <sender>{$orgin_name}</sender>

                                

                                <message>

                                 <text>
                                    81araba.com üyeliğinizi onaylatın
                                  Kod: {$kod}
                                    
                                    </text>

                                    <receipents>

                                        <number>{$gsm}</number>

                                    </receipents>

                                </message>

                            </order>

                    </request>

EOS;

 

 

$result = sendRequest('http://api.seycell.com/v1/send-sms',$xml,array('Content-Type: text/xml'));


//Donen xml degerini sisteminizde parse etmek icin

//http://www.lalit.org/lab/convert-xml-to-array-in-php-xml2array/

//adresindeki kutuphaneyi oneririz

	  
	  
	
	echo "Firmanız kayıt altına alındı. 81ARABA.COM'dan gelecek olan SMS'i onaylatın <strong>Firmanızı onaylanmak için lütfen arayın 543 252 00 89</strong> ";
	echo "<meta http-equiv='refresh' content='3;URL=http://81araba.com/smsonay.php'>";
	
	}
else
{
	echo "İPTAL! Lütfen tekrar deneyin.";
}

						
}
						else{	
						echo "Başka bir firma bu adı kullanıyor.";
						}
							}}} ?>
				</div>
				<?php if(empty($_POST['ka'])) {?><div class="row">
					<strong>Yukarıdaki bilgilerimin doğrulunu ve hizmet kullanım şartlarını onaylıyorum. <br><span><a href="#">Araçlarınıza yapılacak rezarvasyonlar isterseniz sms ile bilgilendirilecektir. Bunu firma panelinden ayarlayabilirsiniz.</a>	</span>	<br><sup>	Araçlarınızda yer alan bilgilerin tüm içeriği ile ilgili yasal yükümlülükler içeriği oluşturan kullanıcı / firmaya aittir.</sup>			</strong><div class="col-md-12">
						<button type="submit" class="btn">Firmanı Kaydettir</button>
					</div>
					
				</div><?php } ?>
				</form>


			</div>
		</div>
		
	</section>

	
	<?php include "footer.php"; ?>
