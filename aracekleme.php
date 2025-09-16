<?php if(empty($_POST['aracadi'])){ ?>

<div class="full_w">
				<div class="h_title">Araç </div>
				<form action="index.php?sayfa=aracekleme"  enctype="multipart/form-data" method="post">
					<div class="element">
						<label for="name">Araç Adı</label>
						<input id="name" name="aracadi" class="text" value="" />
					</div>
					
							<div class="element">
						<label for="name">Fiyat</label>
						<input id="name" name="fiyat" class="text" value="" />
					</div>
					
						<div class="element">
						<label for="name">Marka Adı</label>
						<input id="name" name="marka" class="text" value="" />
					</div>
					
							<div class="element">
						<label for="name">Model</label></label>
						<input id="name" name="model" class="text" value="" />
					</div>
					
					
						<div class="element">
						<label for="name">Yıl</label>
						<input id="name" name="yil" class="text" value="" />
					</div>
					
					<div class="element">
						<label for="name">Motor</label>
						<input id="name" name="motor" class="text" value="" />
					</div>
					
					<div class="element">
						<label for="name">Vites</label>
						<input id="name" name="vites" class="text" value="" />
					</div>
					
					<div class="element">
						<label for="name">Kasa Tipi</label>
						<input id="name" name="kasa" class="text" value="" />
					</div>
					
					<div class="element">
						<label for="name">Yakıt</label>
						<input id="name" name="yakit" class="text" value="" />
					</div>
					
					<div class="element">
						<label for="name">Teslimat</label>
						<select name="teslim">
  <option value="adrese">Adrese Teslim</option>
  <option value="kendi">Kendisi Teslim</option>

</select> 
					</div>
					
					
					<div class="element">
						<label for="name">Resim #1</label>
						<input type="file" name="dosya[]" id="dosya[]"  />
					
					
					
						<label for="name">Resim #2</label>
						<input type="file" name="dosya[]" id="dosya[]" />
					
					
					
					
						<label for="name">Resim #3</label>
						<input type="file" name="dosya[]" id="dosya[]" />
					
					
					
					
					
						<label for="name">Resim #4</label>
						<input type="file" name="dosya[]" id="dosya[]"  />
					</div>
					
					
					
					
					
						<div class="element">
						<label for="name">Kategori</label>
					
  <select name="kategori">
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
$firma123 = $satir2['id'];
				$il = $satir2['il'];
						
						$aracadi = mysql_real_escape_string($_POST['aracadi']);
						$fiyat = mysql_real_escape_string($_POST['fiyat']);
						$marka = mysql_real_escape_string($_POST['marka']);
						$model = mysql_real_escape_string($_POST['model']);
						$yil = mysql_real_escape_string($_POST['yil']);
						$motor = mysql_real_escape_string($_POST['motor']);
						$vites = mysql_real_escape_string($_POST['vites']);
						$kasa = mysql_real_escape_string($_POST['kasa']);
						$yakit = mysql_real_escape_string($_POST['yakit']);
						$teslim = mysql_real_escape_string($_POST['teslim']);
						$kat = $_POST['kategori'];
						
						
					$ekle = mysql_query("insert into arac values('', '$aracadi', '$fiyat', '$marka', '$model', '$yil', '$motor', '$vites', '$kasa', '$yakit', '$firma123', '$il', '$teslim', '0', '$kat')");
					
					$sql66 = mysql_query("select * from arac order by id desc limit 0, 1");
					$id55 = mysql_fetch_array($sql66); 
					global $id1;
					 $id1 = $id55['id'];
					 
$klasor="../resim";
$dosya_sayi=count($_FILES['dosya']['name']);
    for($i=0;$i<$dosya_sayi;$i++){
        if(!empty($_FILES['dosya']['name'][$i])){
         move_uploaded_file($_FILES['dosya']['tmp_name'][$i],$klasor."/".md5($_FILES['dosya']['name'][$i]));
         
         $ad = md5($_FILES['dosya']['name'][$i]);
       $uploadimage = mysql_query("insert into resim values('', '$ad', '$id1')");
        }else{ echo "hata var!"; }
    }
        
        
					if($ekle and $uploadimage){
						echo "<div class='n_ok'><p>Aracınız Eklendi</p></div>";
						}else{ echo "hata!"; echo $uploadimage."--". $ekle;}
						}?>
				
				
				
			
