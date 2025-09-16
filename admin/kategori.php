					<?php
	
	$islem = $_GET['islem'];
	$id = $_GET['id'];
	if($islem == "sil"){
		
		$sil = mysql_query("delete from kategoriler where id=$id");
		if($sil){
			
			header ("Refresh: 2; url=index.php?sayfa=kategori");
			
			}else{
				
				
				}
		
		}elseif($islem == "ekle"){
			if(empty($_POST['kat'])){
			?>
			
			<div class="full_w">
				<div class="h_title">Kategori Ekle</div>
				<form action="index.php?sayfa=kategori&islem=ekle"  method="post">
					
					<div class="element">
						<label for="name">Kategori Adı</label>
						<input id="name" name="kat" class="text" value="" />
					</div>
					
						
	
					<div class="entry">
						<button type="submit" class="add">Ekle</button>
					</div>
				</form>
			</div>
			
			<?php
			
			}else{
				
				$kat = $_POST['kat'];
				
				$ekle = mysql_query("insert into kategoriler values('', '$kat')");
				if($ekle){
					
					header("Location: index.php?sayfa=kategori");
					
					}else{
						echo "HATA!";
						
						}
				
				}
		}
	
		
		else{
				
				 
			?>
			<div class="full_w">
				<div class="h_title">Kategoriler</div>
				<h2>Kategoriler</h2>
				<div class="entry">
					<div class="sep"></div>
				</div>
				<table>
					<thead>
						<tr>
							<th scope="col">ID</th>
							<th scope="col">Adı</th>
							<th scope="col" style="width: 65px;">Modify</th>
						</tr>
					</thead>
						
					<tbody>
					<?php		$sql = mysql_query("SELECT * FROM kategoriler");
while($satir = mysql_fetch_array($sql)) {	 ?>
						<tr>
							<td class="align-center"><?php echo $satir['id']; ?></td>
							<td><?php echo $satir['ad']; ?></td>
						
							<td>
								
								<a href="index.php?sayfa=kategori&islem=sil&id=<?php echo $satir['id']; ?>" class="table-icon delete" title="Sil"></a>
							</td>
						</tr>
						<?php }}?>
						
					</tbody>
				</table>
			</div>
