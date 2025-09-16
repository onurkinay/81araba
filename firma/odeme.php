<?php 

include "../config.php";
$firma = $_POST["item_name"];
$tl = $_POST['mc_gross'];
	if (!empty($_POST))
	{
	$tarih1 = date('Y-m-d', strtotime('+1 month'));
	$tarih2 = date('Y-m-d', strtotime('+1 year'));
	

	
	if($tl == "30"){
				$ekle = mysql_query("UPDATE firma SET sms = '1', smstarih = '$tarih' WHERE id = '$firma'");
			}
					elseif($tl == "240"){
						
							$ekle = mysql_query("UPDATE firma SET sms = '2', smstarih = '$tarih2' WHERE id = '$firma'");
						}elseif($tl == "50"){
								$cek = mysql_query("SELECT * FROM firma WHERE id = '$firma'");
								$cektarih = mysql_fetch_array($cek);
								$parca = $cektarih['tarih'];
								
								$tar = explode("-", $parca);
$tarih = mktime(0, 0, 0, $tar[0], $tar[1], $tar[2]);
	$tarih2 = strtotime('+1 year', $tarih);
	$tarih3 = date("d-m-Y", $tarih2);
								
								
								$ekle = mysql_query("UPDATE firma SET tarih = '$tarih3' WHERE id = '$firma'");
							
							}
			
	}
	
	?>
