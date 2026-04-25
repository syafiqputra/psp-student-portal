<?php



use Dom\Mysql;



$host = "sql213.infinityfree.com";

$user = "if0_41722275";

$password = "Syaf1q07"; 

$db_name = "if0_41722275_chapter4";



$conn = new mysqli($host, $user,$password,$db_name);



if ($conn ->connect_error) {

    die ("DB connection error: ".$conn -> connect_error);

}



?>