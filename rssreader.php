<?php


header("Content-Type: text/html; charset=utf-8"); 

$xml=simplexml_load_file('http://81araba.com/rss2.php');


foreach($xml as $rss){
$i=0;

$title= $rss->item->title ;

foreach($rss->item as $bolum){

$title2= $bolum->title;
$description=$bolum->description ;
$link= $bolum->link;                         

?> <a href="<?php echo $link[$i]; ?>"><?php echo $title2[$i]; ?></a> <?php

echo "<br>";

}
}
$i++; 
?>
