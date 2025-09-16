<?php
   # ========================================================================  #
   #
   #  Yazar (Author):     Yusuf Tuğrul Kocaman
   #  Sürüm (Version):	  1.1 
   #  Tarih (Date):       21 Şubat 2013 (February 21, 2013)
   #  Amaç (Purpose):     Resimleri ayarlanabilir bir kaliteyle boyutlandırır ve
   #  ayarlanmış bir dizine kayıt eder. (Resize images with adjustable
   #  quality and save adjustable directory.)
   #  Gereksinimler (Requires): Min PHP Ver.: 5.0.0 ve GD2 Kütüphanesi 
   #  Örnek Kullanım (Example):
   #      include 'nesne.boyutlandirma.php';               
   #      $resim=new boyutlandir('http://files.kulturlupenguen.com/logo.png');              
   #      $resim::boyutlan('x ekseni','y ekseni');   
   #      $resim->kaydet('dosya/ve/dizin/adi.png','kalite oranı (yüzde olarak)');               
   #  ------------------------------------------------------------------------------------
   #  // Watermark
   #      $resim::watermark('watermark adresi');
   #  // Watermark işlevi boyutlandırma işleminden sonra, kaydet'ten önce kullanılmalıdır.
   #  ------------------------------------------------------------------------------------
   #  // Ekrana bastır
   #      $resim->yazdir(0=PNG , 1= JPG, 2=GIF); // 3 değerden birini alır: 0,1,2
   #  ------------------------------------------------------------------------------------
   #  // Süper PNG sıkıştırıcı
   #      $resim->pngSikistirici(); // İşlem sırasında kaydet veya yazdırdan önce eklenmesi yeterli.
   #  -----------------------------------------------------------------------------------
   #  // Orantılı büyütme ( scale )
   #       $resim->buyut(150); // 1.5 katına çıkarır resmin boyutlarını.
   #  -----------------------------------------------------------------------------------
   #  Notlar:
   #  Yukarısı artizlik olsun diye ama ne yaparsın :)
   #  PNG sıkıştırma oranı gerçekten güzel. Ama diğer türleri denemeyin!
   #  MIT ve GPL lisansı ile korunmaktadır.Bunun dışında asıl kaynak olarak beni ve blogumu
   #  gösterdikten sonra istediğiniz şekilde kullanabilirsiniz.
   # ========================================================================  #

/* 
Kendimiz debug yapmak istediğimiz için hata raporunu kapattık.
*/
error_reporting(0);
   class boyutlandir{
		/* 
		Resmin kaynağını belirleyebilir.
		$_FILES değişkeni kullanılabilir.
		Resim URI'si yazılabilir.
		Sınıf açılırken belirlenir.
		@tür : statik değişken
		@erişim : özel
		*/
		private static $resim;
		/*
		Watermark eklemesinde kullanılır.
		Resimin kaynağını belirler.
		@tür: statik değişken
		@erişim: özel
		*/
		private static $url;
		/*
		Kaynak resmin eni ( x ekseni )
		@tür: statik değişken
		@erişim: özel
		*/
		private static $en;
		/*
		Kaynak resmin boyu ( y ekseni )
		@tür: statik değişken
		@erişim: özel
		*/
		private static $boy;
		/*
		Kaynak resmin işlenmiş halini oluşturur.
		Sınıf içerisinde bolca kullanılır.
		Boyutlanmış resimdir.
		@tür: statik değişken
		@erişim: özel
		*/
		private static $bresim;
		/*
		Dosya türünün uzantısını belirlemede kullanılır.
		Kaynak URI veya $_FILES değişkeniyle kullanılır.
		@tür: statik değişken
		@erişim: özel
		*/
		private static $uzanti; 
		/*
		Hata raporu sunar.
		Birden fazla hata olabilir.
		Dizi halindedir.
		Resim işlenirken sorun oluşursa bildirir.
		@tür: statik değişken
		@erişim: açık
		*/
		private static $__hata = array();
		/*
		Sınıfın başlamasıyla beraber kaynağı alır.
		Kaynağı değişkenlere atar.
		@tür: sihirli işlev
		@erişim: açık
		*/
		function __construct($dosya){
			if (!extension_loaded('gd')) { 
			self::$__hata[] = 'Bu sınıf kullanabilmeniz için GD (Graphics Draw) kütüphanesinin yüklü olması gerekmektedir!';
			exit;
			}
				// Resimi açması için birazdan yazacağımız işlevden yardım aldık.
				self::$resim = self::dosyaAc($dosya) or die(self::$__hata[] = 'Belirtilen kaynağa ulaşılamadı.');
				self::$url  = $dosya;
				// ** En ve boy al.
				self::$en = imagesx(self::$resim);
				self::$boy = imagesy(self::$resim);
		}
		/*
		Kaynak dosyayı açar.
		Dosya türüne göre resim oluşturur.
		@tür: statik işlev
		@erişim: özel

		*/
		private static function dosyaAc($dosya){
			if(is_array($dosya)){
				self::$uzanti = strtolower(strrchr($dosya['tmp_name'],'.'));
			}else{
				self::$uzanti = strtolower(strrchr($dosya,'.'));
				}
				// Dosya uzantısını aldık ve şimdi hangi tür olduğuna bakıyoruz
				// Ve resimi oluşturuyoruz.
				switch(self::$uzanti)
				{
				case '.jpg':
				case '.jpeg':
					$resim = @imagecreatefromjpeg($dosya);
					break;
				case '.gif':
					$resim = @imagecreatefromgif($dosya);
					break;
				case '.png':
					$resim = @imagecreatefrompng($dosya);
					// Alpha kanalını karıştırmayı bırak ve işine geri dön dostum.
					imagealphablending($resim,true);
					// Alpha kanalını kaydet!
					imagesavealpha($resim,false);
					break;
				case '':
					$r = $dosya['type'];
					if($r == 'image/jpeg'){
					$resim = @imagecreatefromjpeg($dosya['tmp_name']);
					}elseif($r == 'image/png'){
					$resim = @imagecreatefrompng($dosya['tmp_name']);
					}elseif($r == 'image/gif'){
					$resim = @imagecreatefromgif($dosya['tmp_name']);
					}
				default:
					self::$__hata[] = '<strong> Dosya kaynağı</strong> belirtilmedi.';
					break;
				}
				return $resim;
		}
		/*
		Resmi boyutlandırır.
		Uzantıya göre işlem yapar.
		Kırpma yapamaz.
		@tür: statik işlev
		@erişim: açık
		*/
		public static function boyutlan($en,$boy){
			
			if(!is_numeric($en) and !is_numeric($boy)){
				
		$trace = debug_backtrace();
        self::$__hata[] =  $trace[0]['file'] . ' dosyasının <b>' . $trace[0]['line'] . '. satırında</b> ' .'<em>boyutlan()</em> ile <b>integer olmayan</b> veriler belirlendi :<b>' . $en.'&nbsp;'.$boy.'</b>';
				
			}
			if($en == null and $boy == null){
			$en = imagesx(self::$resim);
			$boy = imagesy(self::$resim);
			}
				self::$bresim = imagecreatetruecolor($en, $boy);
				if(self::$uzanti = '.png'){
				imagealphablending(self::$bresim,false);
				imagesavealpha(self::$bresim,true);
				}
				imagecopyresampled(self::$bresim, // Resimi aktardık.
				self::$resim, 0, 0, 0, 0, // Ana resimden kopyaladık.
				$en, $boy,
				self::$en, self::$boy);
		}
		/*
		İşlenmiş resmi kaydeder.
		Dizin ve kaliteye bağlı olarak çalışır.
		"dizin" değişkenine göre tür dönüşümü yapar.
		@tür: dinamik işlev
		@erişim: açık
		*/		
		public function kaydet($dizin=null,$tur,$kalite=100){
				if($dizin === null){ $uzanti = '.'.$tur;}else{
				$uzanti = strtolower(strrchr($dizin,'.'));
				}
				switch($uzanti)
				{
				case '.jpeg':
				case '.jpg':
					if (imagetypes() & IMG_JPG){
					$bg = imagecolorallocate(self::$bresim, 255, 255, 255);
					imagefill(self::$bresim, 0, 0, $bg); // :)
					imagejpeg(self::$bresim, $dizin, $kalite);
					imagedestroy(self::$bresim);
					}
					break;
				case '.png':
					if (imagetypes() & IMG_PNG){
					imagepng(self::$bresim,$dizin,$this->kalitepng($kalite));
					imagedestroy(self::$bresim);
					}
					break;
				case '.gif':
					if (imagetypes() & IMG_GIF){
					imagealphablending(self::$bresim, false);
					$transparent=imagecolorallocatealpha(self::$bresim,0,0,0,127);
					imagecolortransparent(self::$bresim,$transparent);
					imagegif(self::$bresim,$dizin); 
					imagedestroy(self::$bresim);
					}
					break;
						default:
		$trace = debug_backtrace();
        self::$__hata[] =  $trace[0]['file'] . ' dosyasının <b>' . $trace[0]['line'] . '. satırında</b> ' .'<em>kaydet()</em> ile belirsiz bir resim türü istendi: <b>' . $uzanti . '</b>';
							break;
				}
		}
		/*
		PNG resim kalitesini belirler.
		Kaliteyi ters çevirerek sıkıştırmayı belirler.
		@tür: dinamik işlev
		@erişim: özel
		*/
		private function kalitepng($kalite){
			$yenikalite = round(($kalite/100) *9);
			// 0 en iyisi, 9 en kötüsü. bknz:http://tr2.php.net/imagepng
			$terscevir = 9 - $yenikalite;
			// Ters çevirilecek ve sıkıştırılmayacak.
			return $terscevir;
		}
		/*
		Belirtilen resme bir damga vurar.
		Resme vurulacak damga "adres" değişkeninde saklıdır.
		Resmin ortasına damga vurulur.
		@tür: statik işlev
		@erişim: açık
		*/
		public static function watermark($adres){
			$d = imagecreatefrompng($adres);
				if($d == null){
						$trace = debug_backtrace();
						self::$__hata[] =  $trace[0]['file'] . ' dosyasının <b>' . $trace[0]['line'] . '. satırında</b> ' .'<em>watermark()</em> için belirsiz bir resim türü kaynağı belirlendi: <b>' . $adres . '</b>';
				
				}
			/* 
			Resmin tam ortasına getirelim ki bunu ilk önce kağıdın resmini 2 ye bölerek
			ardından ise damgası vurulacak resmi 2 ye bölüp yuvarlayarak alıyoruz. Çünkü
			her iki tarafa da eşit dağılacak. Mesela 110 px'lik bir resim 55px sağa 55px soladır.
			*/
			$marge_right = round(imagesx(self::$resim)/2)-round(imagesx($d)/2);
			$marge_bottom = round(imagesy(self::$resim)/2)-round(imagesy($d)/2);
			$sx = imagesx($d);
			$sy = imagesy($d);
			/*
			Yukarıdaki hesap ile damgayı ana resimin üzerine kopyalıyoruz. Ardından 
			damganın yüksekliğini ve enini orijinal olarak alarak işlemi gerçekleştiriyoruz.
			Eğer damga küçültülecekse belli başlı işlemler yapıldıktan sonra tekrar imagesx ve imagesy
			fonksiyonlarıyla kullanılabilir.
			*/ 
			imagecopy(self::$resim, $d,
			imagesx(self::$resim)-$sx-$marge_right,
			imagesy(self::$resim)-$sy-$marge_bottom, 0, 0,
			imagesx($d),imagesy($d));
			return self::$bresim;
		}
		/*
		Belirtilen resmi ekrana bastırır.
		@tür: dinamik işlev
		@erişim: açık
		*/
		public function yazdir($tip=0 , $kalite=100){
			if($this->sayisal_kontrol($tip)){
			if($tip > 3){
			$tip = 0;
			}
			if($tip == 0 ){
			header('content-type:image/png');
			imagepng(self::$bresim, null, $this->kalitepng($kalite));
			// Eğer tip yerine 0 konulursa PNG olarak ortaya çıkacak.
			}elseif($tip == 1){
			header('content-type:image/jpeg');
			imagejpeg(self::$bresim, null, $kalite);
			// Eğer tip yerine 1 belirlenilirse JPG olarak ekrana yazılacak.
			}else{
			header('content-type:image/gif');
			imagegif(self::$bresim);
			// Hiçbiri değilse GIF olarak bastır.
			}
			}
		}
		/*
		PNG Resmi 8 Bit'e dönüştürür.
		Çok büyük sıkıştırma oranı sağlar.
		Transparan özelliği vardır.
		JPEG ve GIF resimlerde performansı düşüktür.
		@tür: dinamik işlev
		@erişim: açık
		*/
		public function pngSikistirici(){
			$en = imagesx(self::$resim);
			$boy = imagesy(self::$resim);
			$im = imagecreatetruecolor($en,$boy);
			$dosya = imagecreatefrompng(self::$url);
			// 255 renkli bir palete sahip bir resme dönüştürelim
			imagetruecolortopalette($im, false, 255);
			// Saydamlık kanalını hazırlıyoruz.
			$alpha_kanal = imagecolorallocatealpha($im, 0, 0, 0, 127);
			imagecolortransparent($im, $alpha_kanal);
			// Resmi doldur.
			imagefill($im, 0, 0, $alpha_kanal);
			// Diğer resimden kopyala
			imagecopy($im,$dosya, 0, 0, 0, 0, $en, $boy);
			// Resimi palete aktarıyoruz. 8 bit
			imagetruecolortopalette($im, false, 255);
			imagesavealpha($im,true);
			return self::$bresim = $im;
		}
		
		/*
		Belirtilen resim boyutlandırılırken oranlar şaşarsa,
		resim büyütülür ve kırpılır.
		Veya isteğe göre de kırpılabilir.
		@tür: statik işlev
		@erişim: açık
		*/
		public static function kirp(){
		}
		/*
		Resmi yüzde olarak küçültür veya büyültür.
		@tür: dinamik işlev
		@erişim: açık
		*/		
		public static function buyut($yuzde){
			
			if( !is_numeric($yuzde) ){
				
		$trace = debug_backtrace();
        self::$__hata[] =  $trace[0]['file'] . ' dosyasının <b>' . $trace[0]['line'] . '. satırında</b> ' .'<em>buyut()</em> ile <b>integer olmayan</b> veriler belirlendi :<b>'.$yuzde.'</b>';
				
			}
			if($yuzde === null){
				$yuzde = 100;
			}
			$en = imagesx(self::$resim) * ($yuzde/100);
			$boy = imagesy(self::$resim) * ($yuzde/100);
			
				self::$bresim = imagecreatetruecolor($en, $boy);
				if(self::$uzanti = '.png'){
				imagealphablending(self::$bresim,false);
				imagesavealpha(self::$bresim,true);
				}
				imagecopyresampled(self::$bresim, // Resimi aktardık.
				self::$resim, 0, 0, 0, 0, // Ana resimden kopyaladık.
				$en, $boy,
				self::$en, self::$boy);
		}
		/*
		Hangi dosyanın hangi satırında problem olduğu raporlar.
		*/
		public function debug(){
			foreach(self::$__hata as $value => $deger){
				echo $deger."<br>";
			}
		}
		private function sayisal_kontrol($int){
			if( !is_numeric($int) ){
				return false;
			}elseif( is_numeric($int) ){
				return true;
			}else{
			self::$__hata[] = 'Fonksiyonlara girilen değerler <strong> birer sayı değiller.</strong>';		
			}
		}
		/*
		Nesnenin kopyalanmasını önler.
		@tür: sihirli işlev
		@erişim: açık
		*/
		public function __clone(){}
		/*
		Sınıfın işi bittiğinde değişkenleri sıfırlar.
		@tür: sihirli işlev
		@erişim: açık
		*/
		public function __destruct(){
		self::$en = null;
		self::$boy = null;
		self::$resim = null;
		self::$bresim = null;
		
		}		
}
// :)
?>