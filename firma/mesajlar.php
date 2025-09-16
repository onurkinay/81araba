					<?php
	
	$islem = $_GET['islem'];
	$id = $_GET['id'];
	$firma123 = $_SESSION['firma'];
	if($islem == "sil"){
		
		$sil = mysql_query("delete from mesajlar where id=$id AND firma = '$firma123'");
		if($sil){
			
			header ("Refresh: 2; url=index.php?sayfa=mesajlar");
			
			}else{
				
				
				}
		
		}
		
	
		
		else{
				
				 
			?>
			<div class="full_w">
				<div class="h_title">Mesajlar</div>
				<h2>Mesajlar</h2>
				<div class="entry">
					<div class="sep"></div>
				</div>
				<table>
					<thead>
						<tr>
							<th scope="col">ID</th>
							<th scope="col">Ad</th>
							<th scope="col">Soyad</th></th>
							<th scope="col">Telefon</th>
						
							<th scope="col">Araç</th>
						
							<th scope="col" style="width: 65px;">Modify</th>
						</tr>
					</thead>
						
					<tbody>
					<?php		$sql = mysql_query("SELECT * FROM mesajlar WHERE firma = '$firma123'");
while($satir = mysql_fetch_array($sql)) {	 ?>
						<tr>
							<td class="align-center"><?php echo $satir['id']; ?></td>
							<td><?php echo $satir['ad']; ?></td>
							<td><?php echo $satir['soyad']; ?></td>
							<td><?php echo $satir['tel']; ?></td>
					
								<td><?php echo $satir['arac']; ?></td>
						
							<td>
								
								<a href="index.php?sayfa=mesajlar&islem=sil&id=<?php echo $satir['id']; ?>" class="table-icon delete" title="Sil"></a>
							</td>
						</tr>
						<?php }?>
						
					</tbody>
				</table>
			</div>
<?php }  ?>
