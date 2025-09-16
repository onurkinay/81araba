<?php if(empty($_POST['aracadi'])){ ?>
	
<script type="text/javascript">
	   function kontrol(){
if(document.form1.aracadi.value=="" || document.form1.fiyat.value=="" || document.form1.yil.value=="" || document.form1.vites.value=="" ||
   document.form1.yakit.value=="")
{
	alert("Lütfen formu boş bırakmayın.");

	return false;
	}
}
 function isNumber(evt)
      {
         var charCode = (evt.which) ? evt.which : event.keyCode
         if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;

         return true;
      }

</script>
<div class="full_w">
				<div class="h_title">Araç </div>
				<form action="index.php?sayfa=aracekleme" name="form1"  enctype="multipart/form-data" method="post" onsubmit="return kontrol()">
					<div class="element">
						<label for="name">Araç Adı</label>Örn: Hyundai i30 2013
						<input id="name" name="aracadi" class="text" maxlength="23" value="" />
					</div>
					
						
							
							<div class="element">
						<label for="name">Fiyat</label>
						<input id="name" name="fiyat" class="text" maxlength="4"  onkeypress="return isNumber(event)" value="" />
					</div>
					
							
					
					
						<div class="element">
						<label for="name">Yıl</label>
						<input id="name" name="yil" class="text" maxlength="4" value="" />
					</div>
					
					<div class="element">
						<label for="name">Vites</label>
						<input id="name" name="vites" class="text" value="" />
					</div>
					
					
					<div class="element">
						<label for="name">Yakıt</label>
						<input id="name" name="yakit" class="text" value="" />
					</div>
					
					
					
					
					<div class="element">
						<label for="name">Araç Resmi #1</label>
						<input type="file" name="dosya[]" id="dosya[]"  />
					
					
					
						<label for="name">Araç Resmi #2</label>
						<input type="file" name="dosya[]" id="dosya[]" />
					
					
					
					
						<label for="name">Araç Resmi #3</label>
						<input type="file" name="dosya[]" id="dosya[]" />

					</div>
					
					
					<div class="element" style="color: red;">
						<label for="name">Teslimat Nasıl Yapılacak</label><br>
						<select name="teslim">
  <option value="adrese">Adrese Teslim Edilebilir</option>
  <option value="kendi">Ofisimizden Alınacak</option>

</select> 
					</div>
					
					
						<div class="element" style="color: red;">
						<label id="kategori" for="name">Kategori</label>
					
  <select name="kategori" class="err">
<?php
						$sql = mysql_query("SELECT * FROM kategoriler ORDER BY `id`");
while($satir = mysql_fetch_array($sql)) { ?>
	
	 <option value="<?php echo $satir['id']; ?>"><?php echo $satir['ad']; ?></option><?php
}  
						?>
</select> 
</div>

							
	
					<div class="entry">
						<button type="submit" class="add">Ekle</button>
					</div>
				</form>
			</div>
			
			<?php }
			
			else{ 
						$firma = $_SESSION['firma'];
		
					$sql2 = mysql_query("SELECT * FROM firma WHERE kullanici_adi = '$firma'");
$satir2 = mysql_fetch_array($sql2);
$firma1238 = $satir2['id'];
$sayicek = mysql_query("SELECT * FROM arac WHERE firma= '$firma1238'"); $aracsayi = mysql_num_rows($sayicek);
				if($aracsayi == 5){
					
					
						echo "<div class='n_error'><p>Hata! Sadece 5 araç ekleyebilirsiniz</p></div>";
					
					}else{
				
				
				
				
						$firma = $_SESSION['firma'];
		
				$sql2 = mysql_query("SELECT * FROM firma WHERE kullanici_adi = '$firma'");
$satir2 = mysql_fetch_array($sql2);
$firma123 = $satir2['id'];
				$il = $satir2['il'];
						
						$aracadi = mysql_real_escape_string($_POST['aracadi']);
						$fiyat = mysql_real_escape_string($_POST['fiyat']);
						
					
						$yil = mysql_real_escape_string($_POST['yil']);
						
						$vites = mysql_real_escape_string($_POST['vites']);
					
						$yakit = mysql_real_escape_string($_POST['yakit']);
						$teslim = mysql_real_escape_string($_POST['teslim']);
						$kat = $_POST['kategori'];
						
						
					$ekle = mysql_query("insert into arac values('', '$aracadi', '$fiyat', '$yil',  '$vites', '$yakit', '$firma123', '$il', '$teslim', '0', '$kat')");
					
					$sql66 = mysql_query("select * from arac order by id desc limit 0, 1");
					$id55 = mysql_fetch_array($sql66); 
					global $id1;
					 $id1 = $id55['id'];
					 
$klasor="../resim";
$dosya_sayi=count($_FILES['dosya']['name']);
    for($i=0;$i<$dosya_sayi;$i++){
        if(!empty($_FILES['dosya']['name'][$i])){
			
			
			$ad = rand(0,999999999);
		
         move_uploaded_file($_FILES['dosya']['tmp_name'][$i],$klasor."/".$ad);
 $resim_yolu = "../resim".$ad;
 $kayit_yeri = "../resim";
 $img = imagecreatefromjpeg($resim_yolu);
$max_en = 549;
$max_boy = 359;

$genislik = imagesx($img);
$yukseklik = imagesy($img);

$x_oran = $max_en  / $genislik; 
$y_oran = $max_boy / $yukseklik; 

if (($genislik <= $max_en) and ($yukseklik <= $max_boy)){
         $yeni_genislik  = $genislik;
         $yeni_yukseklik = $yukseklik;
} else if (($x_oran * $yukseklik) < $max_boy){
         $yeni_genislik  = $max_en;
         $yeni_yukseklik = ceil($x_oran * $yukseklik);     
} else {
         $yeni_genislik  = ceil($y_oran * $genislik);
         $yeni_yukseklik = $max_boy;     
} 

$tmp_img = imagecreatetruecolor($yeni_genislik, $yeni_yukseklik);
imagecopyresized($tmp_img, $img, 0, 0, 0, 0, $yeni_genislik, $yeni_yukseklik, $genislik, $yukseklik);
imagejpeg($tmp_img, $kayit_yeri.$resim_adi, 100);     
    
       $uploadimage = mysql_query("insert into resim values('', '$ad', '$id1')");
        }else{ }
    }
        
        
					if($ekle and $uploadimage){
						echo "<div class='n_ok'><p>Aracınız Eklendi</p></div> <meta http-equiv='refresh' content='2;URL=http://81araba.com/firma/index.php?sayfa=aracekleme'> ";
						}else{ echo "hata!"; echo $uploadimage."--". $ekle;}
						}}?>
				
				
				
			
