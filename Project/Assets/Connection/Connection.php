<?php
$ServerName ="localhost";
$UserName ="root";
$DBPassword ="";
$DBName ="db_danceclass";

$Con =mysqli_connect($ServerName,$UserName,$DBPassword,$DBName);
if(!$Con)
{
	echo "connection failed";
}
?>